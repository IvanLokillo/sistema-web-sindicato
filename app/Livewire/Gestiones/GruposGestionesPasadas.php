<?php

namespace App\Livewire\Gestiones;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GruposGestionesPasadas extends Component
{
    public $gestiones = [];
    public $gestion_seleccionada = '';
    
    // Variables Financieras por Grupo
    public $resumen_grupos = [];
    public $total_ingresos_anio = 0;
    public $total_deudas_anio = 0;

    public $mostrarModalDetalles = false;
    public $grupoSeleccionadoNombre = '';
    public $grupoSeleccionadoId = '';
    public $detallesMensuales = [];

    public function mount()
    {
        // Obtener los años únicos que existen en las recaudaciones para llenar el select
        $years = DB::table('recaudaciones')
            ->selectRaw('YEAR(fecha_emision) as anio')
            ->whereNotNull('fecha_emision')
            ->distinct()
            ->orderBy('anio', 'desc')
            ->pluck('anio');

        foreach ($years as $year) {
            $this->gestiones[$year] = 'Gestión ' . $year;
        }
    }

    public function updatedGestionSeleccionada($value)
    {
        if ($value) {
            $this->calcularResumenPorGrupos($value);
        } else {
            $this->resumen_grupos = [];
            $this->total_ingresos_anio = 0;
            $this->total_deudas_anio = 0;
        }
    }

    public function calcularResumenPorGrupos($gestion)
    {
        $this->resumen_grupos = [];
        $this->total_ingresos_anio = 0;
        $this->total_deudas_anio = 0;

        // Consulta optimizada: Agrupa directamente por grupo y suma montos según el estado
        $resultados = DB::table('recaudaciones')
            ->join('socios', 'recaudaciones.socio_id', '=', 'socios.id')
            ->join('grupos', 'socios.grupo_id', '=', 'grupos.id')
            ->select(
                'grupos.id as grupo_id',
                'grupos.nombre as nombre_grupo',
                DB::raw("SUM(CASE WHEN recaudaciones.estado IN ('pagado', 'valido', 'completado') THEN recaudaciones.monto ELSE 0 END) as ingresos"),
                DB::raw("SUM(CASE WHEN recaudaciones.estado = 'pendiente' THEN recaudaciones.monto ELSE 0 END) as deudas")
            )
            ->whereYear('recaudaciones.fecha_emision', $gestion)
            ->groupBy('grupos.id', 'grupos.nombre')
            ->orderBy('grupos.nombre', 'asc')
            ->get();

        foreach ($resultados as $row) {
            $this->resumen_grupos[] = [
                'grupo_id' => $row->grupo_id,
                'nombre_grupo' => $row->nombre_grupo,
                'ingresos' => $row->ingresos,
                'deudas' => $row->deudas
            ];

            // Sumamos al total general del año
            $this->total_ingresos_anio += $row->ingresos;
            $this->total_deudas_anio += $row->deudas;
        }
    }

    public function verDetalles($grupoId, $nombreGrupo)
    {
        $this->grupoSeleccionadoId = $grupoId;
        $this->grupoSeleccionadoNombre = $nombreGrupo;
        $this->detallesMensuales = $this->obtenerDatosMensualesReales($grupoId, $this->gestion_seleccionada);
        $this->mostrarModalDetalles = true;
    }

    public function cerrarModal()
    {
        $this->mostrarModalDetalles = false;
    }

    private function obtenerDatosMensualesReales($grupoId, $gestion)
    {
        // Consulta agrupada por mes (del 1 al 12)
        $resultadosMes = DB::table('recaudaciones')
            ->join('socios', 'recaudaciones.socio_id', '=', 'socios.id')
            ->select(
                DB::raw("MONTH(recaudaciones.fecha_emision) as mes_num"),
                DB::raw("SUM(CASE WHEN recaudaciones.estado IN ('pagado', 'valido', 'completado') THEN recaudaciones.monto ELSE 0 END) as ingreso"),
                DB::raw("SUM(CASE WHEN recaudaciones.estado = 'pendiente' THEN recaudaciones.monto ELSE 0 END) as deuda")
            )
            ->where('socios.grupo_id', $grupoId)
            ->whereYear('recaudaciones.fecha_emision', $gestion)
            ->groupBy(DB::raw("MONTH(recaudaciones.fecha_emision)"))
            ->orderBy(DB::raw("MONTH(recaudaciones.fecha_emision)"))
            ->get();

        // Nombres de meses en español para cruzar con el número de mes
        $nombresMeses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $datos = [];
        
        // Inicializamos los 12 meses en cero para que la tabla no se vea vacía
        for ($i = 1; $i <= 12; $i++) {
            $datos[$i] = [
                'mes' => $nombresMeses[$i],
                'ingreso' => 0,
                'deuda' => 0,
            ];
        }

        // Rellenamos con los datos reales que vinieron de la BD
        foreach ($resultadosMes as $row) {
            $mesNum = $row->mes_num;
            if (isset($datos[$mesNum])) {
                $datos[$mesNum]['ingreso'] = (float) $row->ingreso;
                $datos[$mesNum]['deuda'] = (float) $row->deuda;
            }
        }

        return array_values($datos);
    }

    public function imprimirResumenGrupos()
    {
        if ($this->gestion_seleccionada) {
            $url = route('gestiones.grupos.imprimir', ['gestion' => $this->gestion_seleccionada]);
            $this->dispatch('ejecutar-impresion', url: $url);
        }
    }

    public function render()
    {
        return view('livewire.gestiones.grupos-gestiones-pasadas')->layout('layouts.admin');
    }
}