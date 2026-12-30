<?php

namespace App\Livewire\Extractos;

use Livewire\Component;
use App\Models\DeudaExSocio;
use Carbon\Carbon;

class DeudasExtractos extends Component
{
    public $search = '';
    public $searchHistorial = '';

    // Función para cobrar la deuda total del ex-afiliado
    public function pagarDeudaExSocio($deudaExSocioId)
    {
        $registro = DeudaExSocio::find($deudaExSocioId);

        if ($registro && $registro->estado === 'pendiente') {
            $registro->update([
                'estado'              => 'pagado',
                'cobrado_por_user_id' => auth()->id(),
                'fecha_pago'          => Carbon::now(),
            ]);

            session()->flash('message', "Deuda de {$registro->nombre_completo} saldada exitosamente.");
        }
    }

    public function render()
    {
        $termPendientes = '%' . trim($this->search) . '%';
        $termHistorial  = '%' . trim($this->searchHistorial) . '%';

        // 1. Ex-Socios con deudas PENDIENTES (FIFO: Primeros en entrar/congelarse, primeros en salir)
        // Se ordenan por 'created_at' ASC para atender primero las deudas más antiguas.
        $deudoresPendientes = DeudaExSocio::with('usuarioElimino')
            ->where('estado', 'pendiente')
            ->where(function ($q) use ($termPendientes) {
                $q->where('nombre_completo', 'like', $termPendientes)
                  ->orWhere('ci', 'like', $termPendientes)
                  ->orWhere('codigo_original', 'like', $termPendientes);
            })
            ->orderBy('created_at', 'asc') // FIFO
            ->take(5) // Límite estricto de 5 registros
            ->get();

        // Total restante de pendientes para informar en la interfaz
        $totalPendientes = DeudaExSocio::where('estado', 'pendiente')->count();

        // 2. Historial de Ex-Socios PAGADOS (Últimos 5 pagos procesados)
        $historialPagados = DeudaExSocio::with(['usuarioElimino', 'usuarioCobro'])
            ->where('estado', 'pagado')
            ->where(function ($q) use ($termHistorial) {
                $q->where('nombre_completo', 'like', $termHistorial)
                  ->orWhere('ci', 'like', $termHistorial)
                  ->orWhere('codigo_original', 'like', $termHistorial);
            })
            ->orderBy('fecha_pago', 'desc') // Los pagos más recientes arriba
            ->take(5) // Límite estricto de 5 registros
            ->get();

        return view('livewire.extractos.deudas-extractos', [
            'deudoresPendientes' => $deudoresPendientes,
            'totalPendientes'    => $totalPendientes,
            'historialPagados'   => $historialPagados,
        ])->layout('layouts.admin');
    }
}