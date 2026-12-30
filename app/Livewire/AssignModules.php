<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AssignModules extends Component
{
    // Definimos todos los módulos del sistema (los keys se guardan en la BD)
    public $modulosDisponibles = [
        'afiliados'  => 'Afiliados',
        'sanciones'  => 'Sanciones y Reglamentos',
        'extractos'  => 'Extractos',
        'gestiones'  => 'Gestiones Pasadas',
        'aportes'    => 'Aportes',
        'hojas_ruta' => 'Hojas de Ruta',
        'grupos'     => 'Grupos',
        'respaldos'  => 'Respaldos y Seguridad'
    ];

    public function toggleModule($userId, $module)
    {
        $exists = DB::table('module_user')
            ->where('user_id', $userId)
            ->where('module_name', $module)
            ->exists();

        if ($exists) {
            DB::table('module_user')
                ->where('user_id', $userId)
                ->where('module_name', $module)
                ->delete();
        } else {
            DB::table('module_user')->insert([
                'user_id' => $userId, 
                'module_name' => $module,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    public function render()
    {
        // Obtenemos todos los usuarios y sus permisos actuales en una sola consulta
        $users = User::all();
        $permisosActuales = DB::table('module_user')->get()->groupBy('user_id');

        return view('livewire.assign-modules', [
            'users' => $users,
            'permisosActuales' => $permisosActuales
        ])->layout('layouts.admin');
    }
}