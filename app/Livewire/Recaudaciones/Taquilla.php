<?php

namespace App\Livewire\Recaudaciones;

use Livewire\Component;
use App\Models\Recaudacion;
use App\Models\Socio;
use App\Models\Configuracion;
use App\Models\Sindicato;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Taquilla extends Component
{
    public $monto = 0;
    public $precio_hoja_ruta = 0;
    public $mostrar_ajuste_precios = false;
    public $search = '';
    public $selected_socio_id = null;
    public $info_cliente = '';
    public $cantidad = 1;
    public $tipo_emision = 'fisico';

    public $deudas_pendientes_count = 0;
    public $proxima_cuota_texto = '';
    public $socio_bloqueado = false;

    public function mount()
    {
        $config = Configuracion::where('clave', 'precio_hoja_ruta')->first();
        if (!$config) {
            $config = new Configuracion();
            $config->clave = 'precio_hoja_ruta';
            $config->valor = '25.00';
            $config->save();
        }

        $this->precio_hoja_ruta = floatval($config->valor);
        $this->monto = $this->precio_hoja_ruta;
    }

    private function getConfigDias()
    {
        $sindicato = Sindicato::first();
        return [
            'inicio' => $sindicato->dia_inicio_aportes ?? Carbon::MONDAY,
            'fin'    => $sindicato->dia_fin_aportes ?? Carbon::FRIDAY
        ];
    }

    public function seleccionarSocio($id)
    {
        $socio = Socio::find($id);
        if ($socio) {
            $this->selected_socio_id = $id;
            $this->info_cliente = $socio->codigo . ' - ' . strtoupper($socio->nombre_completo) . ' (Placa: ' . ($socio->placa ?? 'S/P') . ')';
            $this->search = '';
            $this->cantidad = 1;
            $this->tipo_emision = 'fisico';
            $this->socio_bloqueado = (bool) $socio->bloqueado_aportes;

            $this->sincronizarDeudas($socio);

            $this->deudas_pendientes_count = Recaudacion::where('socio_id', $socio->id)
                ->where('tipo_transaccion', 'hoja_ruta')
                ->where('estado', 'pendiente')
                ->count();

            $this->calcularProximaCuota($socio);
        }
    }

    private function sincronizarDeudas($socio)
    {
        $configDias = $this->getConfigDias();
        $fechaInicioSemanaActual = Carbon::now('America/La_Paz')->startOfWeek($configDias['inicio']);

        $fechaIngreso = $socio->fecha_ingreso ? Carbon::parse($socio->fecha_ingreso) : $socio->created_at;
        if (!$fechaIngreso) $fechaIngreso = Carbon::now('America/La_Paz');

        $lunesInicioIngreso = $fechaIngreso->copy()->startOfWeek($configDias['inicio']);

        $pagosRealizados = Recaudacion::where('socio_id', $socio->id)
            ->where('tipo_transaccion', 'hoja_ruta')
            ->whereIn('estado', ['valido', 'pagado'])
            ->get();

        foreach ($pagosRealizados as $pago) {
            if (preg_match('/DEL (\d{2}-\d{2}-\d{4})/', $pago->numero_recibo, $matches)) {
                $fechaStr = $matches[1];
                Recaudacion::where('socio_id', $socio->id)
                    ->where('tipo_transaccion', 'hoja_ruta')
                    ->where('estado', 'pendiente')
                    ->where('numero_recibo', 'like', "%{$fechaStr}%")
                    ->delete();
            }
        }

        $diasSumar = $configDias['fin'] >= $configDias['inicio'] 
            ? ($configDias['fin'] - $configDias['inicio']) 
            : (7 - $configDias['inicio'] + $configDias['fin']);

        $inicioIteracion = $lunesInicioIngreso->copy();

        while ($inicioIteracion->lessThan($fechaInicioSemanaActual)) {
            $fechaStr = $inicioIteracion->format('d-m-Y');

            $existeRegistro = Recaudacion::where('socio_id', $socio->id)
                ->where('tipo_transaccion', 'hoja_ruta')
                ->whereIn('estado', ['valido', 'pagado', 'pendiente', 'bloqueado']) 
                ->where('numero_recibo', 'like', "%{$fechaStr}%")
                ->exists();

            if (!$existeRegistro) {
                $cuotaNro = intval($lunesInicioIngreso->diffInWeeks($inicioIteracion)) + 1;
                $finIteracion = $inicioIteracion->copy()->addDays($diasSumar);
                $textoBase = "H.R. SEMANAL Nº {$cuotaNro} DEL {$fechaStr} AL {$finIteracion->format('d-m-Y')}";
                
                $estadoDeuda = $socio->bloqueado_aportes ? 'bloqueado' : 'pendiente';
                $montoDeuda = $socio->bloqueado_aportes ? 0 : $this->precio_hoja_ruta;

                Recaudacion::create([
                    'tipo_transaccion'  => 'hoja_ruta',
                    'socio_id'          => $socio->id,
                    'cajero_id'         => Auth::id() ?? 1,
                    'monto'             => $montoDeuda,
                    'fecha_emision'     => Carbon::now('America/La_Paz'),
                    'fecha_vencimiento' => $finIteracion,
                    'numero_recibo'     => $textoBase,
                    'estado'            => $estadoDeuda
                ]);
            }
            $inicioIteracion->addWeek();
        }
    }

    private function calcularProximaCuota($socio)
    {
        $configDias = $this->getConfigDias();
        $fechaInicioSemanaActual = Carbon::now('America/La_Paz')->startOfWeek($configDias['inicio']);

        $fechaIngreso = $socio->fecha_ingreso ? Carbon::parse($socio->fecha_ingreso) : $socio->created_at;
        if (!$fechaIngreso) $fechaIngreso = Carbon::now('America/La_Paz');
        $lunesInicioIngreso = $fechaIngreso->copy()->startOfWeek($configDias['inicio']);
        
        $diasSumar = $configDias['fin'] >= $configDias['inicio'] 
            ? ($configDias['fin'] - $configDias['inicio']) 
            : (7 - $configDias['inicio'] + $configDias['fin']);

        $inicioIteracion = $fechaInicioSemanaActual->copy();
        if ($inicioIteracion->lessThan($lunesInicioIngreso)) {
            $inicioIteracion = $lunesInicioIngreso->copy();
        }

        while (true) {
            $fechaStr = $inicioIteracion->format('d-m-Y');

            $pagado = Recaudacion::where('socio_id', $socio->id)
                ->where('tipo_transaccion', 'hoja_ruta')
                ->whereIn('estado', ['valido', 'pagado', 'bloqueado']) 
                ->where('numero_recibo', 'like', "%{$fechaStr}%")
                ->exists();

            if (!$pagado) {
                $cuotaActual = intval($lunesInicioIngreso->diffInWeeks($inicioIteracion)) + 1;
                $finIteracion = $inicioIteracion->copy()->addDays($diasSumar);
                $this->proxima_cuota_texto = "H.R. SEMANAL Nº {$cuotaActual} DEL {$fechaStr} AL {$finIteracion->format('d-m-Y')}";
                break;
            }

            $inicioIteracion->addWeek();
        }
    }

    public function sumarCantidad() { $this->cantidad++; }
    public function restarCantidad() { if ($this->cantidad > 1) $this->cantidad--; }

    public function guardarPrecios()
    {
        $config = Configuracion::where('clave', 'precio_hoja_ruta')->first();
        if ($config) {
            $config->valor = $this->precio_hoja_ruta;
            $config->save();
        }
        $this->monto = $this->precio_hoja_ruta;
        $this->mostrar_ajuste_precios = false;
        session()->flash('message', 'Precio de Hoja de Ruta actualizado.');
    }

    public function cobrar()
    {
        // Forzamos emisión física mientras virtual está deshabilitado
        $this->tipo_emision = 'fisico';

        $socio = Socio::find($this->selected_socio_id);
        if (!$socio) return;
        
        if ($socio->bloqueado_aportes) {
            session()->flash('error', 'El socio está bloqueado y no puede realizar pagos.');
            return;
        }

        $this->validate([
            'selected_socio_id' => 'required',
            'monto' => 'required|numeric'
        ]);

        $configDias = $this->getConfigDias();
        $fechaInicioSemanaActual = Carbon::now('America/La_Paz')->startOfWeek($configDias['inicio']);

        $fechaIngreso = $socio->fecha_ingreso ? Carbon::parse($socio->fecha_ingreso) : $socio->created_at;
        if (!$fechaIngreso) $fechaIngreso = Carbon::now('America/La_Paz');
        $lunesInicioIngreso = $fechaIngreso->copy()->startOfWeek($configDias['inicio']);

        $diasSumar = $configDias['fin'] >= $configDias['inicio'] 
            ? ($configDias['fin'] - $configDias['inicio']) 
            : (7 - $configDias['inicio'] + $configDias['fin']);

        $inicioIteracion = $fechaInicioSemanaActual->copy();
        if ($inicioIteracion->lessThan($lunesInicioIngreso)) {
            $inicioIteracion = $lunesInicioIngreso->copy();
        }

        $exito = 0;

        while ($exito < $this->cantidad) {
            $fechaStr = $inicioIteracion->format('d-m-Y');

            $yaPagado = Recaudacion::where('socio_id', $socio->id)
                ->where('tipo_transaccion', 'hoja_ruta')
                ->whereIn('estado', ['valido', 'pagado', 'bloqueado'])
                ->where('numero_recibo', 'like', "%{$fechaStr}%")
                ->exists();

            if (!$yaPagado) {
                $cuotaActual = intval($lunesInicioIngreso->diffInWeeks($inicioIteracion)) + 1;
                $finIteracion = $inicioIteracion->copy()->addDays($diasSumar);
                $textoBase = "H.R. SEMANAL Nº {$cuotaActual} DEL {$fechaStr} AL {$finIteracion->format('d-m-Y')} (" . ucfirst($this->tipo_emision) . ")";

                $deudaExistente = Recaudacion::where('socio_id', $socio->id)
                    ->where('tipo_transaccion', 'hoja_ruta')
                    ->where('estado', 'pendiente')
                    ->where('numero_recibo', 'like', "%{$fechaStr}%")
                    ->first();

                if ($deudaExistente) {
                    $deudaExistente->update([
                        'cajero_id' => Auth::id() ?? 1,
                        'monto' => $this->monto,
                        'fecha_emision' => Carbon::now('America/La_Paz'),
                        'numero_recibo' => $textoBase,
                        'estado' => 'valido'
                    ]);
                } else {
                    Recaudacion::create([
                        'tipo_transaccion'  => 'hoja_ruta',
                        'socio_id'          => $socio->id,
                        'cajero_id'         => Auth::id() ?? 1,
                        'monto'             => $this->monto,
                        'fecha_emision'     => Carbon::now('America/La_Paz'),
                        'fecha_vencimiento' => $finIteracion,
                        'numero_recibo'     => $textoBase,
                        'estado'            => 'valido'
                    ]);
                }
                $exito++;
            }
            $inicioIteracion->addWeek();
        }

        session()->flash('message', 'Hoja(s) de Ruta emitida(s) exitosamente.');

        $this->reset(['selected_socio_id', 'info_cliente', 'search', 'deudas_pendientes_count', 'proxima_cuota_texto', 'socio_bloqueado']);
        $this->cantidad = 1;
        $this->monto = $this->precio_hoja_ruta;
        $this->tipo_emision = 'fisico';
    }

    public function render()
    {
        $resultados = [];
        if (strlen(trim($this->search)) > 0) {
            $term = '%' . trim($this->search) . '%';
            $resultados = Socio::where('estado', 'Activo')
                ->where('tipo_socio', 'Propietario')
                ->where(function ($q) use ($term) {
                    $q->where('placa', 'like', $term)
                        ->orWhere('codigo', 'like', $term)
                        ->orWhere('nombre_completo', 'like', $term);
                })->limit(6)->get();
        }

        $recaudacionesDelDia = Recaudacion::with('socio')
            ->where('tipo_transaccion', 'hoja_ruta')
            ->whereIn('estado', ['valido', 'pagado'])
            ->whereDate('fecha_emision', Carbon::now('America/La_Paz')->toDateString())
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.recaudaciones.taquilla', [
            'resultados' => $resultados,
            'recaudacionesDelDia' => $recaudacionesDelDia
        ])->layout('layouts.admin');
    }
}