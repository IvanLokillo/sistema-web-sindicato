<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserManagement extends Component
{
    public $name, $apellido, $email, $ci, $celular, $nickname, $password, $role = 'empleado', $user_id;
    public $isEditing = false;

    // Nuevo método para preparar el formulario de creación
    public function create()
    {
        $this->reset(['name', 'apellido', 'email', 'ci', 'celular', 'nickname', 'password', 'user_id']);
        $this->isEditing = false; // Fuerza el modo creación
        $this->resetValidation();
        $this->dispatch('openModal');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required', 'apellido' => 'required', 'email' => 'required|email|unique:users',
            'ci' => 'required', 'celular' => 'required', 'nickname' => 'required|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $this->name, 'apellido' => $this->apellido, 'email' => $this->email,
            'ci' => $this->ci, 'celular' => $this->celular, 'nickname' => $this->nickname,
            'password' => Hash::make($this->password), 'must_change_password' => false,
        ]);

        $user->assignRole($this->role);

        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'Creó al usuario: ' . $this->nickname, 'created_at' => Carbon::now(),
        ]);

        $this->closeModal();
        session()->flash('message', 'Usuario creado correctamente.');
    }

    public function edit($id)
    {
        $this->resetValidation();
        $user = User::findOrFail($id);
        $this->user_id = $id;
        $this->isEditing = true; // Activa el modo edición
        $this->name = $user->name;
        $this->apellido = $user->apellido;
        $this->email = $user->email;
        $this->ci = $user->ci;
        $this->celular = $user->celular;
        $this->nickname = $user->nickname;
        $this->password = '';
        
        $this->dispatch('openModal');
    }

    public function update()
    {
        $user = User::findOrFail($this->user_id);
        $rules = ['name' => 'required', 'apellido' => 'required', 'ci' => 'required', 'celular' => 'required'];
        if ($this->email != $user->email) $rules['email'] = 'required|email|unique:users,email';
        if ($this->nickname != $user->nickname) $rules['nickname'] = 'required|unique:users,nickname';
        if (!empty($this->password)) $rules['password'] = 'min:6';

        $this->validate($rules);

        $user->update([
            'name' => $this->name, 'apellido' => $this->apellido, 'email' => $this->email,
            'ci' => $this->ci, 'celular' => $this->celular, 'nickname' => $this->nickname,
            'password' => !empty($this->password) ? Hash::make($this->password) : $user->password
        ]);

        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'Actualizó al usuario: ' . $user->nickname, 'created_at' => Carbon::now(),
        ]);

        session()->flash('message', 'Usuario actualizado correctamente.');
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->reset(['name', 'apellido', 'email', 'ci', 'celular', 'nickname', 'password', 'user_id', 'isEditing']);
        $this->dispatch('closeModal');
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user) {
            AuditLog::create(['user_id' => auth()->id(), 'action' => 'Eliminó al usuario: ' . $user->nickname, 'created_at' => Carbon::now()]);
            $user->delete();
            session()->flash('message', 'Usuario eliminado correctamente.');
        }
    }

    public function render()
    {
        return view('livewire.user-management', [
            'users' => User::latest()->get(),
            'logs'  => AuditLog::latest()->take(10)->get()
        ])->layout('layouts.admin');
    }
}