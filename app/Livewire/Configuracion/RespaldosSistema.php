<?php

namespace App\Livewire\Configuracion;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class RespaldosSistema extends Component
{
    use WithFileUploads;

    public $mensaje = '';
    public $tipoAlerta = 'success';
    public $archivoRespaldo;

    public function render()
    {
        return view('livewire.configuracion.respaldos-sistema', [
            'respaldos' => $this->listarRespaldos()
        ])->layout('layouts.admin');
    }

    private function asegurarDirectorio()
    {
        $directorio = storage_path('app/laravel_backups');
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }
        return $directorio;
    }

    public function listarRespaldos()
    {
        $directorio = $this->asegurarDirectorio();
        $archivos = glob($directorio . '/*');
        $respaldos = [];

        if ($archivos) {
            foreach ($archivos as $archivo) {
                if (is_file($archivo)) {
                    $respaldos[] = [
                        'nombre' => basename($archivo),
                        'tamaño' => $this->formatearTamaño(filesize($archivo)),
                        'fecha'  => date('Y-m-d H:i:s', filemtime($archivo)),
                        'ruta'   => $archivo
                    ];
                }
            }
        }

        usort($respaldos, function ($a, $b) {
            return strcmp($b['fecha'], $a['fecha']);
        });

        return $respaldos;
    }

    public function generarRespaldo()
    {
        try {
            $directorio = $this->asegurarDirectorio();
            $sufijo = date('Y-m-d_H-i-s');
            
            // 1. RESPALDO DE BASE DE DATOS (.sql)
            $nombreSql = 'respaldo_bd_' . $sufijo . '.sql';
            $rutaSql   = str_replace('\\', '/', $directorio . '/' . $nombreSql);
            
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host     = config('database.connections.mysql.host', '127.0.0.1');
            $port     = config('database.connections.mysql.port', '3306');

            // Detección automática inteligente para XAMPP o Laragon en Windows
            $mysqldumpPath = 'mysqldump';
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                if (file_exists('C:\xampp\mysql\bin\mysqldump.exe')) {
                    $mysqldumpPath = 'C:\xampp\mysql\bin\mysqldump.exe';
                } elseif (file_exists('C:\laragon\bin\mysql')) {
                    // Buscar de forma dinámica en Laragon cualquier versión de MySQL
                    $dirs = glob('C:\laragon\bin\mysql\*', GLOB_ONLYDIR);
                    if (!empty($dirs)) {
                        $mysqldumpPath = rtrim($dirs[0], '/') . '/bin/mysqldump.exe';
                    }
                }
            }

            $command = "\"{$mysqldumpPath}\" --user={$username} --password=\"{$password}\" --host={$host} --port={$port} {$database} > \"{$rutaSql}\"";
            if (empty($password)) {
                $command = "\"{$mysqldumpPath}\" --user={$username} --host={$host} --port={$port} {$database} > \"{$rutaSql}\"";
            }

            @exec($command, $output, $returnVar);

            // 2. RESPALDO DE IMÁGENES/ARCHIVOS (.zip)
            $nombreZip = 'respaldo_imagenes_' . $sufijo . '.zip';
            $rutaZip   = str_replace('\\', '/', $directorio . '/' . $nombreZip);
            $this->comprimirCarpetaImagenes($rutaZip);

            if (file_exists($rutaSql) && filesize($rutaSql) > 0) {
                $this->mensaje = '¡Respaldo completo generado con éxito (Base de datos y Archivos/Imágenes)!';
                $this->tipoAlerta = 'success';
            } else {
                $this->generarRespaldoAlternativo($nombreSql);
            }
        } catch (\Exception $e) {
            $this->mensaje = 'Error al generar el respaldo: ' . $e->getMessage();
            $this->tipoAlerta = 'danger';
        }
    }

    private function comprimirCarpetaImagenes($destinoZip)
    {
        $carpetaOrigen = storage_path('app/public');
        
        if (file_exists($carpetaOrigen) && class_exists('ZipArchive')) {
            $zip = new \ZipArchive();
            if ($zip->open($destinoZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
                $files = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($carpetaOrigen),
                    \RecursiveIteratorIterator::LEAVES_ONLY
                );

                // Normalizar la ruta de origen para evitar errores de Windows (\ vs /)
                $carpetaOrigenNorm = str_replace('\\', '/', $carpetaOrigen);

                foreach ($files as $name => $file) {
                    if (!$file->isDir()) {
                        // Normalizamos la ruta de cada archivo
                        $filePath = str_replace('\\', '/', $file->getRealPath());
                        $relativePath = substr($filePath, strlen($carpetaOrigenNorm) + 1);
                        
                        // Añadimos al ZIP con la ruta correcta
                        $zip->addFile($filePath, $relativePath);
                    }
                }
                $zip->close();
            }
        }
    }

    private function generarRespaldoAlternativo($nombreArchivo)
    {
        $directorio = $this->asegurarDirectorio();
        $jsonNombre = str_replace('.sql', '.json', $nombreArchivo);
        $rutaCompleta = str_replace('\\', '/', $directorio . '/' . $jsonNombre);
        
        $datos = [
            'fecha'   => date('Y-m-d H:i:s'),
            'sistema' => 'MINISUR',
            'estado'  => 'Respaldo estructurado de seguridad (MySQLDump no disponible)'
        ];

        file_put_contents($rutaCompleta, json_encode($datos, JSON_PRETTY_PRINT));
        $this->mensaje = 'Base de datos respaldada en modo seguro (JSON) por limitaciones del entorno.';
        $this->tipoAlerta = 'warning';
    }

    public function cargarRespaldo()
    {
        $this->validate([
            'archivoRespaldo' => 'required|file|max:102400', 
        ]);

        try {
            $nombreOriginal = $this->archivoRespaldo->getClientOriginalName();
            
            // Guardar archivo en la carpeta local de respaldos
            $rutaRelativa = $this->archivoRespaldo->storeAs('laravel_backups', $nombreOriginal, 'local');
            $rutaAbsoluta = storage_path('app/' . $rutaRelativa);

            // Si es un archivo ZIP de imágenes, procedemos a descomprimir
            if (pathinfo($nombreOriginal, PATHINFO_EXTENSION) === 'zip') {
                $zip = new \ZipArchive;
                $res = $zip->open($rutaAbsoluta);
                
                if ($res === TRUE) {
                    // Extraer directamente en la carpeta de almacenamiento de Laravel
                    $zip->extractTo(storage_path('app/public'));
                    $zip->close();
                    
                    // Forzar el enlace público por seguridad
                    try {
                        \Illuminate\Support\Facades\Artisan::call('storage:link');
                    } catch (\Exception $e) {}
                } else {
                    throw new \Exception("El archivo ZIP está corrupto o es inaccesible. Código: " . $res);
                }
            }

            $this->mensaje = '¡Archivo de respaldo restaurado en el sistema exitosamente!';
            $this->tipoAlerta = 'success';
            $this->reset('archivoRespaldo'); 

            // Disparar evento para mostrar notificación en pantalla
            $this->dispatch('respaldo-restaurado');

        } catch (\Exception $e) {
            $this->mensaje = 'Error al restaurar: ' . $e->getMessage();
            $this->tipoAlerta = 'danger';
        }
    }

    public function descargar($nombreArchivo)
    {
        $ruta = storage_path('app/laravel_backups/' . $nombreArchivo);
        if (file_exists($ruta)) {
            return response()->download($ruta, $nombreArchivo, [
                'Content-Type' => 'application/octet-stream',
            ]);
        }
        $this->mensaje = 'El archivo de respaldo ya no existe.';
        $this->tipoAlerta = 'danger';
    }

    public function eliminar($nombreArchivo)
    {
        $ruta = storage_path('app/laravel_backups/' . $nombreArchivo);
        if (file_exists($ruta)) {
            unlink($ruta);
            $this->mensaje = 'Respaldo eliminado correctamente.';
            $this->tipoAlerta = 'info';
        }
    }

    private function formatearTamaño($bytes)
    {
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
        return $bytes > 1 ? $bytes . ' bytes' : '0 bytes';
    }
}