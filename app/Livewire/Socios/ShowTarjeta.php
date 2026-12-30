<?php

namespace App\Livewire\Socios;

use Livewire\Component;
use App\Models\Socio;
use App\Models\Sindicato; // Carga el modelo para obtener el logo del sistema
use Carbon\Carbon;

class ShowTarjeta extends Component
{
    public Socio $socio;
    public $antiguedad;

    public function mount(Socio $socio)
    {
        // Carga la relación 'grupo' para asegurar que el nombre esté disponible en la vista
        $this->socio = $socio->load('grupo');
        
        // Calcula la antigüedad automáticamente
        if ($socio->fecha_ingreso) {
            $fecha = Carbon::parse($socio->fecha_ingreso);
            $hoy = Carbon::now();
            $this->antiguedad = $fecha->diff($hoy)->format('%y años, %m meses, %d días');
        } else {
            $this->antiguedad = 'Fecha de ingreso no registrada';
        }
    }

    public function render()
    {
        // Obtiene la configuración del sindicato (donde se guarda el logo del sistema)
        $sindicato = Sindicato::first();

        return view('livewire.socios.show-tarjeta', [
            'sindicato' => $sindicato
        ])->layout('layouts.admin');
    }
}