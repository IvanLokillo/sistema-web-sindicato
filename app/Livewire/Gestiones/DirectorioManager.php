<?php

namespace App\Livewire\Gestiones;

use Livewire\Component;
use App\Models\Directorio;
use App\Models\Socio;

class DirectorioManager extends Component
{
    public $gestion_inicio, $gestion_fin, $cargo;
    public $nombre_persona;
    
    public $buscar_socio = '';
    public $socio_seleccionado_id = null;

    protected $rules = [
        'gestion_inicio' => 'required|integer|min:2000',
        'gestion_fin' => 'required|integer|gte:gestion_inicio',
        'cargo' => 'required|string|max:100',
        'nombre_persona' => 'required|string|max:150',
    ];

    public function seleccionarSocio($id, $nombreCompleto)
    {
        $this->socio_seleccionado_id = $id;
        $this->nombre_persona = $nombreCompleto;
        $this->buscar_socio = '';
    }

    public function removerSocioSeleccionado()
    {
        $this->socio_seleccionado_id = null;
        $this->nombre_persona = '';
        $this->buscar_socio = '';
    }

    public function guardarMiembro()
    {
        $this->validate();

        Directorio::create([
            'gestion_inicio' => $this->gestion_inicio,
            'gestion_fin' => $this->gestion_fin,
            'cargo' => $this->cargo,
            'nombre_persona' => $this->nombre_persona,
        ]);

        $this->reset(['cargo', 'nombre_persona', 'buscar_socio', 'socio_seleccionado_id']); 
        session()->flash('message', 'Miembro asignado al directorio con éxito.');
    }

    public function eliminarMiembro($id)
    {
        Directorio::find($id)->delete();
        session()->flash('message', 'Miembro eliminado correctamente.');
    }

    public function render()
    {
        // AQUÍ EL CAMBIO: Obtenemos todo y lo agrupamos por el periodo
        $directoriosAgrupados = Directorio::orderBy('gestion_inicio', 'desc')
                              ->orderBy('cargo', 'asc')
                              ->get()
                              ->groupBy(function($item) {
                                  // Esto crea grupos con el nombre "2025 - 2026", etc.
                                  return $item->gestion_inicio . ' - ' . $item->gestion_fin;
                              });

        $resultados_busqueda = [];
        if (strlen($this->buscar_socio) >= 2) {
            $resultados_busqueda = Socio::where('nombre_completo', 'like', '%' . $this->buscar_socio . '%')
                                        ->take(5)
                                        ->get();
        }

        return view('livewire.gestiones.directorio-manager', [
            'directoriosAgrupados' => $directoriosAgrupados, // Enviamos los datos agrupados
            'resultados_busqueda' => $resultados_busqueda
        ])->layout('layouts.admin');
    }
}