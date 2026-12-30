<?php

namespace App\Livewire\Socios;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Socio;
use App\Models\Recaudacion;
use App\Models\DeudaExSocio;
use Illuminate\Support\Facades\Storage;

class ListSocios extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteSocio($id)
    {
        $socio = Socio::findOrFail($id);

        // EVITAR RE-VACIARES: Si el socio ya está VACANTE, no procesamos de nuevo
        if ($socio->nombre_completo !== 'VACANTE') {
            
            // 1. Calculamos las deudas pendientes que deja esta persona
            $deudasPendientes = Recaudacion::where('socio_id', $socio->id)
                ->where('estado', 'pendiente')
                ->get();

            $montoTotalDeuda = $deudasPendientes->sum('monto');

            // 2. Si se va debiendo dinero, registramos la deuda congelada en DeudaExSocio
            if ($montoTotalDeuda > 0) {
                $detalle = $deudasPendientes->pluck('concepto')->filter()->implode(', ');

                DeudaExSocio::create([
                    'codigo_original'       => $socio->codigo,
                    'nombre_completo'       => $socio->nombre_completo,
                    'ci'                    => $socio->ci,
                    'placa'                 => $socio->placa,
                    'monto_deuda'           => $montoTotalDeuda,
                    'detalle_deuda'         => $detalle ?: 'Deudas acumuladas al momento del retiro',
                    'estado'                => 'pendiente',
                    'eliminado_por_user_id' => auth()->id(),
                ]);
            }

            // 3. LIMPIEZA TOTAL DE DEUDAS PENDIENTES EN RECAUDACIÓN:
            // Eliminamos SIEMPRE todas sus recaudaciones 'pendiente' de la tabla activa.
            // Con esto se garantiza que no sumen como deuda ni en Gestiones Pasadas ni en Grupos.
            Recaudacion::where('socio_id', $socio->id)
                ->where('estado', 'pendiente')
                ->delete();
        }

        // 4. Borramos la foto física
        if ($socio->foto_path && Storage::disk('public')->exists($socio->foto_path)) {
            Storage::disk('public')->delete($socio->foto_path);
        }

        // 5. Vaciamos los datos dejando el código libre para una nueva persona
        $socio->update([
            'nombre_completo' => 'VACANTE',
            'ci'              => 'LIBRE-' . $socio->codigo,
            'placa'           => 'LIBRE-' . $socio->codigo,
            'foto_path'       => '',
            'observaciones'   => '',
            'grupo_id'        => null, // Al quedar null, sus cobros pagados históricos quedan preservados en la tabla recaudaciones sin sumar deudas activas
        ]);

        session()->flash('message', 'Registro vaciado exitosamente. Las deudas pendientes del ex-socio fueron removidas de los reportes activos.');
    }

    public function render()
    {
        $socios = Socio::with('grupoAsignado') 
            ->when($this->search, function($query) {
                $query->where('nombre_completo', 'like', '%' . $this->search . '%')
                      ->orWhere('placa', 'like', '%' . $this->search . '%')
                      ->orWhere('codigo', 'like', '%' . $this->search . '%')
                      ->orWhere('ci', 'like', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.socios.list-socios', compact('socios'))
            ->layout('layouts.admin');
    }
}