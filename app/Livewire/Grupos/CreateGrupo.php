<?php

namespace App\Livewire\Grupos;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Grupo;

class CreateGrupo extends Component
{
    use WithFileUploads;

    public $nombre;
    public $codigo;
    public $logo;

    // Esta función se ejecuta automáticamente cada vez que $nombre cambia
    public function updatedNombre($value)
    {
        // Extrae la primera letra o número de cada palabra (Ej: "Grupo 1 Veloces" -> "G1V")
        preg_match_all('/\b\w/u', $value, $matches);
        $this->codigo = strtoupper(implode('', $matches[0]));
    }

    public function save()
    {
        $this->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:grupos,codigo',
            'logo' => 'nullable|image|max:2048', // Máximo 2MB
        ]);

        $logoPath = null;
        if ($this->logo) {
            $logoPath = $this->logo->store('logos_grupos', 'public');
        }

        Grupo::create([
            'nombre' => $this->nombre,
            'codigo' => $this->codigo,
            'logo_path' => $logoPath,
        ]);

        session()->flash('message', 'Grupo creado exitosamente.');
        return redirect()->route('grupos.index'); // Redirigiremos al listado (lo crearemos después)
    }

    public function render()
    {
        return view('livewire.grupos.create-grupo')->layout('layouts.admin');
    }
}