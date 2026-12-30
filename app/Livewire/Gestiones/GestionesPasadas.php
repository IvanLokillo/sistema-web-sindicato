<?php

namespace App\Livewire\Gestiones;

use Livewire\Component;
use App\Models\Directorio;
use App\Models\Recaudacion;
use Carbon\Carbon;

class GestionesPasadas extends Component
{
    public $gestion_seleccionada = '';
    public $gestiones_disponibles = [];
    
    // Variables Financieras
    public $resumen_mensual = [];
    public $total_ingresos_anio = 0;
    public $total_deudas_anio = 0;

    // Variables de Directorio
    public $miembros_directorio = [];
    public $rango_directorio = '';
    public $mostrar_directorio = false;

    public function mount()
    {
        // 1. Generar la lista de gestiones desde 2025 en adelante
        $anioActual = Carbon::now('America/La_Paz')->year;
        
        for ($i = $anioActual; $i >= 2025; $i--) {
            $this->gestiones_disponibles[$i] = 'Gestión ' . $i;
        }

        // 2. Establecer el año actual como gestión por defecto al cargar
        $this->gestion_seleccionada = $anioActual;
        
        // Cargar los datos inicialmente
        $this->calcularResumenFinanciero($this->gestion_seleccionada);
        $this->cargarDirectorio($this->gestion_seleccionada);
    }

    public function updatedGestionSeleccionada($value)
    {
        if ($value) {
            $this->mostrar_directorio = false;
            $this->calcularResumenFinanciero($value);
            $this->cargarDirectorio($value);
        } else {
            $this->resumen_mensual = [];
            $this->total_ingresos_anio = 0;
            $this->total_deudas_anio = 0;
        }
    }

    public function calcularResumenFinanciero($gestion)
    {
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        
        $this->resumen_mensual = [];
        $this->total_ingresos_anio = 0;
        $this->total_deudas_anio = 0;

        $anioActual = Carbon::now('America/La_Paz')->year;
        $mesActual = Carbon::now('America/La_Paz')->month;

        // Si la gestión es el año actual, mostramos hasta el mes actual. Si es pasada, los 12.
        $limiteMeses = ($gestion == $anioActual) ? $mesActual : 12;

        // Traemos las recaudaciones del año seleccionado
        $recaudacionesAnio = Recaudacion::whereYear('fecha_emision', $gestion)->get();

        // Procesamos mes a mes con los datos reales existentes
        for ($i = 1; $i <= $limiteMeses; $i++) {
            
            $recaudacionesMes = $recaudacionesAnio->filter(function($record) use ($i) {
                return Carbon::parse($record->fecha_emision)->month == $i;
            });

            $ingreso_mes = 0;
            $deuda_mes = 0;

            foreach ($recaudacionesMes as $record) {
                $estado = strtolower($record->estado);
                
                if (in_array($estado, ['pagado', 'valido', 'completado'])) {
                    $ingreso_mes += $record->monto;
                }
                elseif ($estado === 'pendiente') {
                    $deuda_mes += $record->monto;
                }
            }

            $this->resumen_mensual[] = [
                'mes' => $meses[$i - 1],
                'ingresos' => $ingreso_mes,
                'deudas' => $deuda_mes
            ];

            // Sumamos al total anual
            $this->total_ingresos_anio += $ingreso_mes;
            $this->total_deudas_anio += $deuda_mes;
        }
    }

    public function cargarDirectorio($gestion)
    {
        $directorio = Directorio::where('gestion_inicio', '<=', $gestion)
                                ->where('gestion_fin', '>=', $gestion)
                                ->get();

        if ($directorio->count() > 0) {
            $this->miembros_directorio = $directorio;
            $this->rango_directorio = $directorio->first()->gestion_inicio . ' - ' . $directorio->first()->gestion_fin;
        } else {
            $this->miembros_directorio = [];
            $this->rango_directorio = 'Sin asignar';
        }
    }

    public function toggleDirectorio()
    {
        $this->mostrar_directorio = !$this->mostrar_directorio;
    }

    public function render()
    {
        return view('livewire.gestiones.gestiones-pasadas')
               ->layout('layouts.admin');
    }

    public function imprimirResumen()
    {
        if ($this->gestion_seleccionada) {
            $url = route('gestiones.imprimir', ['gestion' => $this->gestion_seleccionada]);
            $this->dispatch('ejecutar-impresion', url: $url);
        }
    }
}