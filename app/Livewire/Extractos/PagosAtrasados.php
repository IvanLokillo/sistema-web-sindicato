<?php

namespace App\Livewire\Extractos;

use Livewire\Component;
use App\Models\Socio;
use App\Models\Recaudacion;
use Carbon\Carbon;

class PagosAtrasados extends Component
{
    public $search = '';
    public $socios = [];
    public $socio_id;
    public $socioSeleccionado;

    public $deudasAgrupadas = [];
    public $cuotasSeleccionadas = [];
    public $totalPagar = 0;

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
        $this->reset(['search', 'socios', 'socio_id', 'socioSeleccionado', 'deudasAgrupadas', 'cuotasSeleccionadas', 'totalPagar']);
    }

    public function seleccionarSocio($id)
    {
        $this->socio_id = $id;
        $this->socioSeleccionado = Socio::find($id);

        $this->cargarDeudas();
    }

    public function cargarDeudas()
    {
        // Traemos todas las recaudaciones pendientes ordenadas desde la más antigua
        $deudas = Recaudacion::where('socio_id', $this->socio_id)
            ->where('estado', 'pendiente')
            ->orderBy('fecha_emision', 'asc')
            ->get();

        $agrupadas = [];
        Carbon::setLocale('es');

        // Definimos el número máximo de cuotas visibles POR MES
        $limitePorMes = 3;

        foreach ($deudas as $d) {
            $fecha = Carbon::parse($d->fecha_emision);
            $mesAnio = ucfirst($fecha->translatedFormat('F Y'));

            // Inicializamos el array del mes si no existe
            if (!isset($agrupadas[$mesAnio])) {
                $agrupadas[$mesAnio] = [];
            }

            // Solo agregamos la cuota si el mes actual aún no ha superado el límite
            if (count($agrupadas[$mesAnio]) < $limitePorMes) {
                $agrupadas[$mesAnio][] = [
                    'id' => $d->id,
                    'fecha_emision' => $fecha->format('d-m-Y'),
                    'concepto' => $d->numero_recibo,
                    'monto' => $d->monto
                ];
            }
        }

        $this->deudasAgrupadas = $agrupadas;
        $this->cuotasSeleccionadas = [];
        $this->totalPagar = 0;
    }

    // Se ejecuta cada vez que el usuario marca o desmarca un checkbox
    public function updatedCuotasSeleccionadas()
    {
        // Calculamos el total dinámicamente sumando los montos de los IDs seleccionados
        $this->totalPagar = Recaudacion::whereIn('id', $this->cuotasSeleccionadas)->sum('monto');
    }

    public function procesarPago()
    {
        if (count($this->cuotasSeleccionadas) > 0) {
            // Actualizamos las cuotas seleccionadas a estado "pagado" (o "valido" según tu bd)
            Recaudacion::whereIn('id', $this->cuotasSeleccionadas)->update([
                'estado' => 'pagado',
                // 'fecha_pago' => Carbon::now('America/La_Paz')->format('Y-m-d') // Descomenta si guardas la fecha exacta de pago
            ]);

            session()->flash('message', '¡Se ha registrado el pago de las cuotas seleccionadas correctamente!');

            // Recargamos las deudas pendientes restantes
            $this->cargarDeudas();
        } else {
            session()->flash('error', 'Debes seleccionar al menos una cuota para pagar.');
        }
    }

    public function render()
    {
        return view('livewire.extractos.pagos-atrasados')->layout('layouts.admin');
    }
}
