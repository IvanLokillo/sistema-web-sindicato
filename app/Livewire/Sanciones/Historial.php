<?php

namespace App\Livewire\Sanciones;

use Livewire\Component;
use App\Models\Socio;
use App\Models\Reglamento;
use App\Models\Sancion;
use Carbon\Carbon;

class Historial extends Component
{
    public $search = '';
    public $socio_seleccionado = null;

    // Campos para la nueva sanción
    public $reglamento_id = '';
    public $observaciones = '';
    public $fecha_sancion;

    public function mount()
    {
        $this->fecha_sancion = Carbon::now('America/La_Paz')->toDateString();
    }

    public function seleccionarSocio($id)
    {
        $this->socio_seleccionado = Socio::with(['sanciones.reglamento'])->find($id);
        $this->search = ''; // Limpiamos el buscador
    }

    public function guardarSancion()
    {
        $this->validate([
            'reglamento_id' => 'required|exists:reglamentos,id',
            'fecha_sancion' => 'required|date',
            'observaciones' => 'nullable|string|max:500'
        ]);

        Sancion::create([
            'socio_id' => $this->socio_seleccionado->id,
            'reglamento_id' => $this->reglamento_id,
            'fecha_sancion' => $this->fecha_sancion,
            'observaciones' => $this->observaciones,
        ]);

        // Recargar los datos del socio para ver la nueva sanción en la tabla
        $this->socio_seleccionado = Socio::with(['sanciones.reglamento'])->find($this->socio_seleccionado->id);

        // Limpiar formulario
        $this->reglamento_id = '';
        $this->observaciones = '';

        session()->flash('message', 'Sanción registrada de forma permanente al historial.');
    }

    public function render()
    {
        $resultados = [];
        if (strlen(trim($this->search)) > 0) {
            $term = '%' . trim($this->search) . '%';
            $resultados = Socio::where('nombre_completo', 'like', $term)
                ->orWhere('codigo', 'like', $term)
                ->orWhere('ci', 'like', $term)
                ->limit(6)->get();
        }

        return view('livewire.sanciones.historial', [
            'resultados' => $resultados,
            'reglamentos_activos' => Reglamento::where('activo', true)->orderBy('categoria')->get()
        ])->layout('layouts.admin');
    }
    public function imprimirHistorial()
    {
        if ($this->socio_seleccionado) {
            // Redirigimos a una ruta que cargará la vista de impresión
            return redirect()->route('sanciones.print', ['id' => $this->socio_seleccionado->id]);
        }
    }
}
