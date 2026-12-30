<?php

namespace App\Livewire\Sanciones;

use Livewire\Component;
use App\Models\Reglamento;
use Livewire\WithPagination;

class Reglamentos extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $descripcion, $categoria = 'Leve', $reglamento_id;
    public $isEditMode = false;
    public $search = '';

    protected $rules = [
        'descripcion' => 'required|string|max:255',
        'categoria' => 'required|in:Leve,Intermedia,Grave',
    ];

    public function render()
    {
        $reglamentos = Reglamento::where('descripcion', 'like', '%' . $this->search . '%')
                                 ->orderBy('categoria')
                                 ->orderBy('id', 'desc')
                                 ->paginate(10);

        return view('livewire.sanciones.reglamentos', compact('reglamentos'))
               ->layout('layouts.admin');
    }

    public function store()
    {
        $this->validate();

        Reglamento::create([
            'descripcion' => $this->descripcion,
            'categoria' => $this->categoria,
            'activo' => true
        ]);

        $this->resetInputFields();
        session()->flash('message', 'Reglamento registrado exitosamente.');
    }

    public function edit($id)
    {
        $reglamento = Reglamento::findOrFail($id);
        $this->reglamento_id = $id;
        $this->descripcion = $reglamento->descripcion;
        $this->categoria = $reglamento->categoria;
        $this->isEditMode = true;
    }

    public function update()
    {
        $this->validate();

        if ($this->reglamento_id) {
            $reglamento = Reglamento::find($this->reglamento_id);
            $reglamento->update([
                'descripcion' => $this->descripcion,
                'categoria' => $this->categoria,
            ]);
            
            $this->resetInputFields();
            session()->flash('message', 'Reglamento actualizado correctamente.');
        }
    }

    public function toggleActivo($id)
    {
        $reglamento = Reglamento::find($id);
        $reglamento->activo = !$reglamento->activo;
        $reglamento->save();
    }

    public function resetInputFields()
    {
        $this->descripcion = '';
        $this->categoria = 'Leve';
        $this->reglamento_id = null;
        $this->isEditMode = false;
    }
}