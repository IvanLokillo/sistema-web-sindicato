<?php

namespace App\Livewire\Operativa;

use Livewire\Component;
use App\Services\RuletaOperativaService;
use Carbon\Carbon;

class RuletaOperativa extends Component
{
    public $fecha_seleccionada;

    public function mount()
    {
        $this->fecha_seleccionada = Carbon::now('America/La_Paz')->format('Y-m-d');
    }

    public function volverHoy()
    {
        $this->fecha_seleccionada = Carbon::now('America/La_Paz')->format('Y-m-d');
    }

    public function render(RuletaOperativaService $service)
    {
        $datosRuleta = $service->obtenerEstadoRuleta($this->fecha_seleccionada);
        $esHoy = $this->fecha_seleccionada === Carbon::now('America/La_Paz')->format('Y-m-d');

        return view('livewire.operativa.ruleta-operativa', [
            'ruleta' => $datosRuleta,
            'esHoy'  => $esHoy,
        ]);
    }
}