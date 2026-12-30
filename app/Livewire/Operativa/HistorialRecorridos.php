<?php

namespace App\Livewire\Operativa;

use Livewire\Component;
use App\Models\Socio;
use App\Models\ControlRecorrido;
use App\Services\RuletaOperativaService;
use Carbon\Carbon;

class HistorialRecorridos extends Component
{
    public $search = '';
    public $selected_socio_id = null;
    public $fecha_filtro;
    public $filtro_estado = 'todos'; // todos | cumplido | observado

    public function mount()
    {
        $this->fecha_filtro = Carbon::now('America/La_Paz')->format('Y-m-d');
    }

    public function seleccionarSocio($id)
    {
        $this->selected_socio_id = $id;
        $this->search = '';
    }

    public function limpiarSocio()
    {
        $this->selected_socio_id = null;
    }

    public function hoy()
    {
        $this->fecha_filtro = Carbon::now('America/La_Paz')->format('Y-m-d');
    }

    public function render(RuletaOperativaService $ruletaService)
    {
        $resultados = [];
        if (strlen(trim($this->search)) > 0) {
            $term = '%' . trim($this->search) . '%';
            $resultados = Socio::with('grupo')
                ->where(function ($q) use ($term) {
                    $q->where('placa', 'like', $term)
                      ->orWhere('codigo', 'like', $term)
                      ->orWhere('nombre_completo', 'like', $term);
                })
                ->limit(8)
                ->get();
        }

        $socioSeleccionado = $this->selected_socio_id
            ? Socio::with('grupo')->find($this->selected_socio_id)
            : null;

        $query = ControlRecorrido::with(['socio', 'grupo', 'linea', 'control'])
            ->whereDate('fecha_recorrido', $this->fecha_filtro)
            ->orderBy('fecha_hora_escaneo', 'desc');

        if ($socioSeleccionado) {
            $query->where('socio_id', $socioSeleccionado->id);
        }

        if ($this->filtro_estado !== 'todos') {
            $query->where('estado_cumplimiento', $this->filtro_estado);
        }

        $recorridos = $query->get();

        // Evaluación operativa del socio en la fecha consultada usando la Ruleta
        $evaluacionDia = null;
        if ($socioSeleccionado) {
            $estadoRuleta = $ruletaService->obtenerEstadoRuleta($this->fecha_filtro);
            $asignacion = collect($estadoRuleta['asignaciones'])->firstWhere('grupo_id', $socioSeleccionado->grupo_id);

            $totalEscaneos = $recorridos->count();
            $cumplidos = $recorridos->where('estado_cumplimiento', 'cumplido')->count();
            $observados = $recorridos->where('estado_cumplimiento', 'observado')->count();

            if (!$asignacion) {
                $evaluacionDia = [
                    'debia_operar' => false,
                    'badge'        => 'secondary',
                    'titulo'       => 'Sin turno en ruleta este día',
                    'detalle'      => 'El grupo del socio no estaba activo en la ruleta operativa para esta fecha.',
                    'linea_toca'   => null,
                ];
            } elseif ($cumplidos > 0) {
                $evaluacionDia = [
                    'debia_operar' => true,
                    'badge'        => 'success',
                    'titulo'       => 'RECORRIDO CUMPLIDO',
                    'detalle'      => "Operó correctamente en la Línea {$asignacion['numero_linea']} ({$asignacion['origen']} - {$asignacion['destino']}) con {$cumplidos} control(es) válido(s).",
                    'linea_toca'   => $asignacion['numero_linea'],
                ];
            } elseif ($observados > 0) {
                $evaluacionDia = [
                    'debia_operar' => true,
                    'badge'        => 'warning',
                    'titulo'       => 'RECORRIDO CON OBSERVACIONES',
                    'detalle'      => "Tiene {$observados} escaneo(s) observado(s). Le correspondía cubrir la Línea {$asignacion['numero_linea']}.",
                    'linea_toca'   => $asignacion['numero_linea'],
                ];
            } else {
                $evaluacionDia = [
                    'debia_operar' => true,
                    'badge'        => 'danger',
                    'titulo'       => 'INCUMPLIMIENTO / SIN ESCANEOS',
                    'detalle'      => "Le correspondía cubrir la Línea {$asignacion['numero_linea']} ({$asignacion['origen']} - {$asignacion['destino']}), pero no registra escaneos en esta fecha.",
                    'linea_toca'   => $asignacion['numero_linea'],
                ];
            }
        }

        return view('livewire.operativa.historial-recorridos', [
            'resultados'        => $resultados,
            'socioSeleccionado' => $socioSeleccionado,
            'recorridos'        => $recorridos,
            'evaluacionDia'     => $evaluacionDia,
        ])->layout('layouts.admin');
    }
}