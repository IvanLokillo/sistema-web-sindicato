<?php

namespace App\Livewire\Socios;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Socio;
use App\Models\Grupo;
use Illuminate\Support\Facades\Storage;

class EditSocio extends Component
{
    use WithFileUploads;

    public $socioId;
    
    // Identificación
    public $codigo, $tipo_socio, $grupo_id;
    
    // Datos Generales
    public $nombre_completo, $ci, $fecha_ingreso, $telefono, $celular, $direccion, $categoria_licencia;
    public $garante, $cod_garante;
    
    // Vehículo
    public $vehiculo, $placa, $chasis, $color, $tipo_combustible, $rua;
    public $vehiculo_a_su_nombre = false, $doc_privado = false, $poder = false;
    
    // Otros
    public $antecedentes, $observaciones, $bloqueado_aportes = false;
    
    // Fotografía
    public $foto; 
    public $foto_actual; 

    public function mount($id)
    {
        $socio = Socio::findOrFail($id);
        $this->socioId = $socio->id;
        
        // Identificación
        $this->codigo = $socio->codigo;
        $this->tipo_socio = $socio->tipo_socio;
        $this->grupo_id = $socio->grupo_id;

        // Datos Generales
        $this->nombre_completo = $socio->nombre_completo;
        $this->ci = $socio->ci;
        $this->fecha_ingreso = $socio->fecha_ingreso;
        $this->telefono = $socio->telefono;
        $this->celular = $socio->celular;
        $this->direccion = $socio->direccion;
        $this->categoria_licencia = $socio->categoria_licencia;
        $this->garante = $socio->garante;
        $this->cod_garante = $socio->cod_garante;

        // Vehículo
        $this->vehiculo = $socio->vehiculo;
        $this->placa = $socio->placa;
        $this->chasis = $socio->chasis;
        $this->color = $socio->color;
        $this->tipo_combustible = $socio->tipo_combustible;
        $this->rua = $socio->rua;
        
        // Checkboxes booleanos
        $this->vehiculo_a_su_nombre = (bool) $socio->vehiculo_a_su_nombre;
        $this->doc_privado = (bool) $socio->doc_privado;
        $this->poder = (bool) $socio->poder;
        $this->bloqueado_aportes = (bool) $socio->bloqueado_aportes;

        // Otros
        $this->antecedentes = $socio->antecedentes;
        $this->observaciones = $socio->observaciones;
        
        $this->foto_actual = $socio->foto_path; 
    }

    public function update()
    {
        $this->validate([
            'nombre_completo' => 'required|string|max:255',
            'ci' => 'required|string',
            'foto' => 'nullable|image|max:15360',
        ]);

        $socio = Socio::findOrFail($this->socioId);
        
        $rutaFoto = $socio->foto_path;

        if ($this->foto) {
            if ($socio->foto_path && Storage::disk('public')->exists($socio->foto_path)) {
                Storage::disk('public')->delete($socio->foto_path);
            }
            $rutaFoto = $this->foto->store('fotos_socios', 'public');
        }

        $grupoFinal = ($socio->tipo_socio === 'Propietario') ? $socio->grupo_id : $this->grupo_id;

        // Verificar si se está quitando el bloqueo
       if ($socio->wasChanged('bloqueado_aportes') && !$socio->bloqueado_aportes) {
        
        // Seleccionamos la clase dinámica según el tipo de socio
        if ($socio->tipo_socio === 'Propietario') {
            $componente = new \App\Livewire\Recaudaciones\Taquilla();
        } else {
            $componente = new \App\Livewire\Recaudaciones\Aportes();
        }

        // Ejecutamos la sincronización para llenar el "hueco de tiempo"
        $componente->mount(); 
        $componente->seleccionarSocio($socio->id); 
    }

        $socio->update([
            'grupo_id' => $grupoFinal,
            'nombre_completo' => $this->nombre_completo,
            'ci' => $this->ci,
            'fecha_ingreso' => $this->fecha_ingreso,
            'telefono' => $this->telefono,
            'celular' => $this->celular,
            'direccion' => $this->direccion,
            'categoria_licencia' => $this->categoria_licencia,
            'garante' => $this->garante,
            'cod_garante' => $this->cod_garante,
            
            'vehiculo' => $this->vehiculo,
            'placa' => $this->placa,
            'chasis' => $this->chasis,
            'color' => $this->color,
            'tipo_combustible' => $this->tipo_combustible,
            'rua' => $this->rua,
            'vehiculo_a_su_nombre' => $this->vehiculo_a_su_nombre ? 1 : 0,
            'doc_privado' => $this->doc_privado ? 1 : 0,
            'poder' => $this->poder ? 1 : 0,
            'bloqueado_aportes' => $this->bloqueado_aportes ? 1 : 0,
            
            'antecedentes' => $this->antecedentes,
            'observaciones' => $this->observaciones,
            'foto_path' => $rutaFoto, 
        ]);

        session()->flash('message', 'Datos del socio actualizados correctamente.');
        return redirect()->route('socios.index');
    }

    public function render()
    {
        $grupos = Grupo::all();
        return view('livewire.socios.edit-socio', compact('grupos'))->layout('layouts.admin');
    }
}