<?php

namespace App\Livewire\Lineas;

use Livewire\Component;
use App\Models\Linea;

class GestionLineas extends Component
{
    public $numero_linea, $origen, $destino;

    public function save()
    {
        $this->validate([
            'numero_linea' => 'required|string|unique:lineas,numero_linea',
            'origen' => 'required|string',
            'destino' => 'required|string',
        ]);

        Linea::create([
            'numero_linea' => $this->numero_linea,
            'origen' => $this->origen,
            'destino' => $this->destino,
        ]);

        $this->reset(['numero_linea', 'origen', 'destino']);
        session()->flash('message', 'Línea registrada correctamente.');
    }

    public function delete($id)
    {
        Linea::findOrFail($id)->delete();
        session()->flash('message', 'Línea eliminada.');
    }

    public function render()
    {
        $lineas = Linea::orderBy('id', 'desc')->get();
        return view('livewire.lineas.gestion-lineas', compact('lineas'))->layout('layouts.admin');
    }
}