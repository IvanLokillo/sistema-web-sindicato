<?php

namespace App\Livewire\Grupos;

use Livewire\Component;
use App\Models\Grupo;
use App\Models\Socio;

class PrintGrupo extends Component
{
    public $grupo;
    public $tipo_lista;

    // Eliminamos la propiedad $socios_chunked de aquí arriba para que Livewire no se confunda

    public function mount($grupo, $tipo)
    {
        $this->grupo = Grupo::findOrFail($grupo);
        $this->tipo_lista = $tipo;
    }

    public function render()
    {
        // Traemos los socios de la base de datos
        $socios = Socio::where('grupo_id', $this->grupo->id)
                       ->where('tipo_socio', $this->tipo_lista)
                       ->orderBy('codigo', 'asc')
                       ->get();

        // Dividimos en bloques de 24 aquí, en caliente, antes de enviarlo a la vista
        $socios_chunked = $socios->chunk(24);

        return view('livewire.grupos.print-grupo', compact('socios_chunked'))
            ->layout('layouts.print'); 
    }
}