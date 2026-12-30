<?php

namespace App\Livewire\Controles;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Control;
use App\Models\Grupo;
use Illuminate\Support\Facades\Storage;

class GestionControles extends Component
{
    use WithFileUploads;

    public $grupo_id,$ci, $nombres,$apellidos, $celular,$foto;

    private function generarCodigoControl(Grupo $grupo): string
    {
        $codigoGrupo = strtoupper(trim($grupo->codigo));$numero = 1;

        while (true) {
            $candidato = "C{$numero}{$codigoGrupo}";
            if (!Control::where('codigo_control', $candidato)->exists()) {
                return $candidato;
            }
            $numero++;
        }
    }

    public function save()
    {
        $this->validate([
            'grupo_id'  => 'required|exists:grupos,id',
            'ci'        => 'required|string|unique:controles,ci',
            'nombres'   => 'required|string',
            'apellidos' => 'required|string',
            'foto'      => 'nullable|image|max:10240',
        ], [
            'grupo_id.required' => 'Debe seleccionar un grupo para asignar al controlador.',
        ]);

        $grupo = Grupo::findOrFail($this->grupo_id);$codigoControl = $this->generarCodigoControl($grupo);

        $rutaFoto = null;
        if ($this->foto) {
            $rutaFoto =$this->foto->store('fotos_controles', 'public');
        }

        Control::create([
            'grupo_id'       => $grupo->id,
            'codigo_control' => $codigoControl,
            'ci'             => $this->ci,
            'nombres'        => $this->nombres,
            'apellidos'      => $this->apellidos,
            'celular'        => $this->celular,
            'foto_path'      => $rutaFoto,
        ]);

        $this->reset(['grupo_id', 'ci', 'nombres', 'apellidos', 'celular', 'foto']);
        session()->flash('message', "Control registrado correctamente. Código de acceso App generado: {$codigoControl}");
    }

    public function delete($id)
    {
        $control = Control::find($id);
        if ($control) {
            if ($control->foto_path) {
                Storage::disk('public')->delete($control->foto_path);
            }
            $control->delete();
            session()->flash('message', 'Personal eliminado correctamente.');
        }
    }

    public function render()
    {
        $controles = Control::with('grupo')->orderBy('id', 'desc')->get();$grupos = Grupo::orderBy('nombre', 'asc')->get();

        $codigoPreview = null;
        if ($this->grupo_id) {$grupoSeleccionado = $grupos->firstWhere('id',$this->grupo_id);
            if ($grupoSeleccionado) {$codigoPreview = $this->generarCodigoControl($grupoSeleccionado);
            }
        }

        return view('livewire.controles.gestion-controles', compact('controles', 'grupos', 'codigoPreview'))
            ->layout('layouts.admin');
    }
}