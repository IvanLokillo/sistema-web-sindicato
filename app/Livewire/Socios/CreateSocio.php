<?php

namespace App\Livewire\Socios;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Socio;
use App\Models\Grupo;

class CreateSocio extends Component
{
    use WithFileUploads;

    // Variables del formulario (se eliminó $conyuge)
    public $tipo_socio = '', $codigo, $nombre_completo, $ci, $fecha_ingreso, $telefono, $celular, $direccion, $grupo_id;
    public $garante, $cod_garante, $categoria_licencia = ''; 
    public $vehiculo, $placa, $chasis, $color, $tipo_combustible = '', $vehiculo_a_su_nombre = false, $rua, $doc_privado = false, $poder = false; 
    public $serie, $antecedentes, $observaciones, $bloqueado_aportes = false;
    public $foto; 
    
    // Esta función se dispara automáticamente cuando cambia una propiedad (tipo_socio o grupo_id)
    public function updated($propertyName)
    {
        if ($propertyName === 'tipo_socio' || $propertyName === 'grupo_id') {
            $this->generarCodigoAutomatico();
        }
    }

    public function generarCodigoAutomatico()
    {
        if (!$this->tipo_socio) {
            $this->codigo = null;
            return;
        }

        if ($this->tipo_socio === 'Propietario' && $this->grupo_id) {
            $grupo = Grupo::find($this->grupo_id);
            if ($grupo) {
                // Cuenta propietarios en este grupo específico
                $cantidad = Socio::where('grupo_id', $this->grupo_id)->where('tipo_socio', 'Propietario')->count();
                $numero = str_pad($cantidad + 1, 3, '0', STR_PAD_LEFT); // Formato 001
                $this->codigo = $grupo->codigo . $numero; // Ej: G1VS001
            }
        } elseif ($this->tipo_socio === 'Conductor') {
            // Conductores son globales
            $cantidad = Socio::where('tipo_socio', 'Conductor')->count();
            $numero = str_pad($cantidad + 1, 6, '0', STR_PAD_LEFT); // Formato 000001
            $this->codigo = 'C' . $numero;
        } else {
            $this->codigo = null;
        }
    }

    public function save()
    {
        $this->validate([
            'codigo' => 'required|unique:socios',
            'nombre_completo' => 'required',
            'ci' => 'required',
            'foto' => 'nullable|image|max:15360', // Máximo 15MB
        ]);

        $rutaFoto = null;
        if ($this->foto) {
            $rutaFoto = $this->foto->store('fotos_socios', 'public');
        }

        Socio::create([
            'tipo_socio' => $this->tipo_socio,
            'codigo' => $this->codigo,
            'nombre_completo' => $this->nombre_completo,
            'ci' => $this->ci,
            'fecha_ingreso' => $this->fecha_ingreso,
            'telefono' => $this->telefono,
            'celular' => $this->celular,
            'direccion' => $this->direccion,
            'grupo_id' => $this->grupo_id,
            'garante' => $this->garante, // Guardado de forma independiente
            'cod_garante' => $this->cod_garante, // Guardado de forma independiente
            'categoria_licencia' => $this->categoria_licencia,
            'vehiculo' => $this->vehiculo,
            'placa' => $this->placa,
            'chasis' => $this->chasis,
            'color' => $this->color,
            'tipo_combustible' => $this->tipo_combustible,
            'vehiculo_a_su_nombre' => $this->vehiculo_a_su_nombre,
            'rua' => $this->rua,
            'doc_privado' => $this->doc_privado,
            'poder' => $this->poder,
            'serie' => $this->serie,
            'antecedentes' => $this->antecedentes,
            'observaciones' => $this->observaciones,
            'bloqueado_aportes' => $this->bloqueado_aportes,
            'estado' => 'Activo',
            'foto_path' => $rutaFoto,
        ]);

        session()->flash('message', 'Socio creado exitosamente.');
        
        return redirect()->route('socios.create'); 
    }

    public function render()
    {
        $grupos = Grupo::all();
        return view('livewire.socios.create-socio', compact('grupos'))->layout('layouts.admin');
    }
}