<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class OptimizarImagenes extends Command
{
    // El comando que escribiremos en la consola
    protected $signature = 'imagenes:optimizar';
    protected $description = 'Comprime y optimiza todas las imágenes existentes en public/storage';

    public function handle()
    {
        $this->info('Iniciando la optimización de imágenes...');
        
        $manager = new ImageManager(new Driver());
        $archivos = Storage::disk('public')->allFiles();
        
        $contador = 0;
        $ahorroTotal = 0;

        foreach ($archivos as $archivo) {
            $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
            
            // Solo procesamos imágenes
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                $rutaCompleta = storage_path('app/public/' . $archivo);
                $pesoOriginal = filesize($rutaCompleta);

                try {
                    // Leemos la imagen
                    $imagen = $manager->read($rutaCompleta);
                    
                    // Si la imagen es muy grande (ej. fotos de celular), la reducimos a máximo 800px de ancho
                    $imagen->scaleDown(width: 800);
                    
                    // Guardamos la imagen comprimiendo su calidad al 75% (ideal para web)
                    $imagen->save($rutaCompleta, quality: 75);
                    
                    // Limpiamos caché de archivos para obtener el nuevo peso real
                    clearstatcache();
                    $pesoNuevo = filesize($rutaCompleta);
                    
                    $ahorro = $pesoOriginal - $pesoNuevo;
                    if ($ahorro > 0) {
                        $ahorroTotal += $ahorro;
                        $contador++;
                        $this->line("Optimizado: {$archivo} (-" . number_format($ahorro / 1024, 2) . " KB)");
                    }

                } catch (\Exception $e) {
                    $this->error("Error al procesar {$archivo}: " . $e->getMessage());
                }
            }
        }

        $this->newLine();
        $this->info("¡Proceso completado!");
        $this->info("Imágenes optimizadas: {$contador}");
        $this->info("Espacio ahorrado: " . number_format($ahorroTotal / 1048576, 2) . " MB");
    }
}