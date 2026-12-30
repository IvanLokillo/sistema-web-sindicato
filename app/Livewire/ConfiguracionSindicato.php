<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Sindicato;
use Illuminate\Support\Facades\Storage;

class ConfiguracionSindicato extends Component
{
    use WithFileUploads;

    public $sindicatoId;
    public $nombre;
    public $logo;
    public $logo_actual;
    public $color_primario;
    public $color_secundario;
    public $color_fondo;
    public $dia_inicio_aportes;
    public $dia_fin_aportes;
    public $direccion;
    public $ciudad;
    public $fecha_fundacion;
    public $personeria_juridica;
    public $afiliacion;

    public function mount()
    {
        $sindicato = Sindicato::first();

        if ($sindicato) {
            $this->sindicatoId = $sindicato->id;
            $this->nombre = $sindicato->nombre;
            $this->logo_actual = $sindicato->logo;
            $this->color_primario = $sindicato->color_primario ?? '#1a429b';
            $this->color_secundario = $sindicato->color_secundario ?? '#fbd214';
            $this->color_fondo = $sindicato->color_fondo ?? '#0f2c6b';
            $this->dia_inicio_aportes = $sindicato->dia_inicio_aportes ?? 1;
            $this->dia_fin_aportes = $sindicato->dia_fin_aportes ?? 5;
            $this->direccion = $sindicato->direccion;
            $this->ciudad = $sindicato->ciudad;
            $this->fecha_fundacion = $sindicato->fecha_fundacion;
            $this->personeria_juridica = $sindicato->personeria_juridica;
            $this->afiliacion = $sindicato->afiliacion;
        }
    }

    public function guardar()
    {
        $this->validate([
            'nombre' => $this->sindicatoId ? 'nullable|string|max:255' : 'required|string|max:255',
            'logo' => 'nullable|image|max:5120', // Máximo 5MB
            'color_primario' => 'nullable|string|max:10',
            'color_secundario' => 'nullable|string|max:10',
            'color_fondo' => 'nullable|string|max:10',
            'dia_inicio_aportes' => 'nullable|integer|between:1,7',
            'dia_fin_aportes' => 'nullable|integer|between:1,7',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'fecha_fundacion' => 'nullable|date',
            'personeria_juridica' => 'nullable|string|max:255',
            'afiliacion' => 'nullable|string|max:255',
        ]);

        $sindicato = Sindicato::find($this->sindicatoId) ?? new Sindicato();

        if ($this->nombre) {
            $sindicato->nombre = $this->nombre;
        }

        if ($this->logo) {
            if ($sindicato->logo && Storage::disk('public')->exists($sindicato->logo)) {
                Storage::disk('public')->delete($sindicato->logo);
            }
            $sindicato->logo = $this->logo->store('logos', 'public');
            $this->logo_actual = $sindicato->logo;
        }

        $sindicato->color_primario = $this->color_primario;
        $sindicato->color_secundario = $this->color_secundario;
        $sindicato->color_fondo = $this->color_fondo;
        $sindicato->dia_inicio_aportes = $this->dia_inicio_aportes;
        $sindicato->dia_fin_aportes = $this->dia_fin_aportes;
        $sindicato->direccion = $this->direccion;
        $sindicato->ciudad = $this->ciudad;
        $sindicato->fecha_fundacion = $this->fecha_fundacion;
        $sindicato->personeria_juridica = $this->personeria_juridica;
        $sindicato->afiliacion = $this->afiliacion;

        $sindicato->save();

        session()->flash('message', 'Configuración guardada correctamente.');

        // Recarga la página para actualizar colores/logo en el layout general
        return redirect()->to(request()->header('Referer'));
    }

    public function render()
    {
        return view('livewire.configuracion-sindicato')->layout('layouts.admin');
    }
}