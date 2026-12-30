<?php

namespace App\Livewire\Grupos;

use Livewire\Component;
use App\Models\Grupo;

class ListGrupos extends Component
{
    public $search = '';
    public $tipo_lista = 'Propietario'; // Por defecto buscará listas de Propietarios

    public function render()
    {
        // Buscamos grupos por nombre o código
        $grupos = Grupo::where('nombre', 'like', '%' . $this->search . '%')
                       ->orWhere('codigo', 'like', '%' . $this->search . '%')
                       ->get();

        return view('livewire.grupos.list-grupos', compact('grupos'))->layout('layouts.admin');
    }
    public function deleteGrupo($id)
    {
        $grupo = \App\Models\Grupo::findOrFail($id);
        
        // Verificamos si tiene socios asignados antes de borrar
        $tieneSocios = \App\Models\Socio::where('grupo_id', $id)->count();
        
        if($tieneSocios > 0) {
            session()->flash('error', 'No puedes eliminar este grupo porque aún tiene socios o códigos registrados.');
            return;
        }

        // Borramos el logo físico si existe
        if ($grupo->logo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($grupo->logo_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($grupo->logo_path);
        }

        $grupo->delete();
        session()->flash('message', 'Grupo eliminado correctamente.');
    }
}