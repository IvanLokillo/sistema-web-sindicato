<?php

namespace App\Livewire\Extractos;

use Livewire\Component;
use App\Models\Socio;
use App\Models\Recaudacion;
use Carbon\Carbon;

class IndexExtractos extends Component
{
    public $search = '';
    public $socios = [];
    public $socio_id;
    public $socioSeleccionado;
    
    public $movimientos = []; // Todos los movimientos del año actual
    public $movimientosVista = []; // Solo los últimos 10 para la pantalla
    public $saldoAnterior = 0; // Deuda acumulada de años anteriores
    public $anioActual;
    public $saldoTotal = 0;

    public function updatedSearch()
    {
        if (strlen($this->search) >= 2) {
            $this->socios = Socio::where('estado', 'activo')
                ->where(function ($q) {
                    $q->where('nombre_completo', 'like', '%' . $this->search . '%')
                      ->orWhere('codigo', 'like', '%' . $this->search . '%')
                      ->orWhere('ci', 'like', '%' . $this->search . '%');
                })->get();
        } else {
            $this->socios = [];
        }
    }

    public function limpiarSeleccion()
    {
        $this->reset(['search', 'socios', 'socio_id', 'socioSeleccionado', 'movimientos', 'movimientosVista', 'saldoAnterior', 'saldoTotal']);
    }

    public function seleccionarSocio($id)
    {
        $this->socio_id = $id;
        $this->socioSeleccionado = Socio::find($id);
        
        $this->generarDeudasAutomaticas($this->socioSeleccionado);
        $this->cargarExtracto();
    }

    private function generarDeudasAutomaticas($socio)
    {
        $hoy = Carbon::now('America/La_Paz');

        // Buscamos la última recaudación registrada de este tipo ordenada por fecha
        $ultimoRegistro = Recaudacion::where('socio_id', $socio->id)
            ->where(function($q) {
                $q->where('numero_recibo', 'like', '%H.R%')
                  ->orWhere('numero_recibo', 'like', '%Hoja de Ruta%')
                  ->orWhere('numero_recibo', 'like', '%Aporte%');
            })
            ->orderBy('fecha_emision', 'desc')
            ->orderBy('id', 'desc') 
            ->first();

        if ($ultimoRegistro) {
            $fechaBase = Carbon::parse($ultimoRegistro->fecha_emision);
            $nroSecuencia = 1;
            
            if (preg_match('/al\s+(\d{2}-\d{2}-\d{4})/', $ultimoRegistro->numero_recibo, $dateMatches)) {
                $fechaBase = Carbon::createFromFormat('d-m-Y', $dateMatches[1]);
            }

            if (preg_match('/N[°º]\s*(\d+)/i', $ultimoRegistro->numero_recibo, $numMatches)) {
                $nroSecuencia = intval($numMatches[1]);
            }

            $tipoTransaccionOriginal = $ultimoRegistro->tipo_transaccion ?? 'ingreso';
            $viernesBase = $fechaBase->isFriday() ? $fechaBase->copy() : $fechaBase->copy()->next(Carbon::FRIDAY);
            
            $lunesSiguiente = $viernesBase->copy()->addDays(3);
            $viernesSiguiente = $lunesSiguiente->copy()->addDays(4);

            while ($lunesSiguiente->lte($hoy)) {
                $nroSecuencia++; 
                $tipo = str_contains(strtolower($ultimoRegistro->numero_recibo), 'aporte') ? 'Aporte Semanal' : 'H.R Semanal';
                
                // Patrón de fecha para verificar si la semana ya existe grabada independientemente de si el texto sufrión cambios menores
                $rangoFechaStr = "del {$lunesSiguiente->format('d-m-Y')} al {$viernesSiguiente->format('d-m-Y')}";
                $nuevoConcepto = "{$tipo} Nº {$nroSecuencia} {$rangoFechaStr} (Automático)";

                $existe = Recaudacion::where('socio_id', $socio->id)
                    ->where('numero_recibo', 'like', "%{$rangoFechaStr}%")
                    ->exists();

                if (!$existe) {
                    Recaudacion::create([
                        'socio_id'          => $socio->id,
                        'cajero_id'         => null,
                        'fecha_emision'     => $lunesSiguiente->format('Y-m-d'), 
                        'fecha_vencimiento' => $viernesSiguiente->format('Y-m-d'),
                        'numero_recibo'     => $nuevoConcepto,
                        'monto'             => $ultimoRegistro->monto,
                        'estado'            => 'pendiente',
                        'tipo_transaccion'  => $tipoTransaccionOriginal,
                    ]);
                }

                $lunesSiguiente->addWeeks(1);
                $viernesSiguiente->addWeeks(1);
            }
        }
    }

    public function cargarExtracto()
    {
        if (!$this->socio_id) return;

        $this->anioActual = Carbon::now('America/La_Paz')->year;

        $records = Recaudacion::where('socio_id', $this->socio_id)
            ->orderBy('fecha_emision', 'asc')
            ->orderBy('id', 'asc') 
            ->get();

        $saldoAcumulado = 0;
        $this->saldoAnterior = 0;
        $this->movimientos = [];

        foreach ($records as $record) {
            $fechaEmision = Carbon::parse($record->fecha_emision);
            $anioRegistro = $fechaEmision->year;
            $venta = $record->monto;
            
            // Evaluar los estados aceptados como PAGADO
            $estaPagado = in_array(strtolower($record->estado), ['pagado', 'valido', 'completado']);
            
            // Si está pagado, el cobro es igual al monto. Si está pendiente o anulado, es 0.
            $cobro = $estaPagado ? $record->monto : 0;

            // Calculamos el saldo iterativo
            $saldoAcumulado += $venta;
            $saldoAcumulado -= $cobro;
            if ($saldoAcumulado < 0) $saldoAcumulado = 0;

            if ($anioRegistro < $this->anioActual) {
                // Acumular la deuda de los años pasados
                $this->saldoAnterior = $saldoAcumulado;
            } else {
                // Guardar los movimientos del año actual
                $textoBase = $record->numero_recibo ?? 'H.R. SEMANAL / APORTE';

                $this->movimientos[] = [
                    'id'       => $record->id,
                    'fecha'    => $fechaEmision->format('d-m-Y'),
                    'numero'   => $record->id,
                    'concepto' => $textoBase,
                    'venta'    => $venta,
                    'cobro'    => $cobro,
                    'saldo'    => $saldoAcumulado,
                    'estado'   => $record->estado
                ];
            }
        }

        $this->saldoTotal = $saldoAcumulado;
        
        // Extraemos solo los últimos 10 para la vista web
        $this->movimientosVista = array_slice($this->movimientos, -10);
    }

    public function imprimirDirecto()
    {
        if ($this->socio_id) {
            $this->dispatch('ejecutar-impresion', url: route('extractos.imprimir', $this->socio_id));
        }
    }

    public function render()
    {
        return view('livewire.extractos.index-extractos')->layout('layouts.admin');
    }
}