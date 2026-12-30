<?php

namespace App\Livewire\Grupos;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Grupo;
use Illuminate\Support\Facades\Storage;

class EditGrupo extends Component
{
    use WithFileUploads;

    public $grupo_id;
    public $nombre;
    public $codigo;
    public $limite_propietarios;
    public $limite_conductores;
    
    public $logo; // Para la imagen nueva que se suba
    public $logo_path_actual; // Para mostrar la imagen actual

    public function mount($id)
    {
        $grupo = Grupo::findOrFail($id);
        
        $this->grupo_id = $grupo->id;
        $this->nombre = $grupo->nombre;
        $this->codigo = $grupo->codigo;
        $this->limite_propietarios = $grupo->limite_propietarios ?? 0;
        $this->limite_conductores = $grupo->limite_conductores ?? 0;
        $this->logo_path_actual = $grupo->logo_path;
    }

    public function save()
    {
        $this->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:grupos,codigo,' . $this->grupo_id, // Ignora el código actual
            'limite_propietarios' => 'required|numeric|min:0',
            'limite_conductores' => 'required|numeric|min:0',
            'logo' => 'nullable|image|max:10240', // Máximo 10MB
        ]);

        $grupo = Grupo::findOrFail($this->grupo_id);

        // Lógica de reemplazo de imagen idéntica al Create
        if ($this->logo) {
            // Borramos el logo anterior si existía físicamente
            if ($this->logo_path_actual && Storage::disk('public')->exists($this->logo_path_actual)) {
                Storage::disk('public')->delete($this->logo_path_actual);
            }
            // Guardamos el nuevo en la misma ruta
            $grupo->logo_path = $this->logo->store('logos_grupos', 'public');
        }

        $grupo->nombre = $this->nombre;
        $grupo->codigo = $this->codigo;
        $grupo->limite_propietarios = $this->limite_propietarios;
        $grupo->limite_conductores = $this->limite_conductores;
        $grupo->save();

        session()->flash('message', 'Grupo actualizado exitosamente.');
        return redirect()->route('grupos.index');
    }

    public function render()
    {
        return view('livewire.grupos.edit-grupo')->layout('layouts.admin');
    }
}