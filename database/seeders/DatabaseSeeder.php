<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ejecutar los Roles y Permisos primero
        $this->call([
            RolePermissionSeeder::class,
        ]);

        // 2. Crear el Administrador inicial
        $admin = User::create([
            'name' => 'Admin',
            'apellido' => 'Principal',
            'email' => 'admin@minisur.com',
            'ci' => '000000',
            'celular' => '70000000',
            'nickname' => 'admin',
            'password' => Hash::make('password123'), // Contraseña inicial
            'must_change_password' => false,
        ]);

        // 3. Asignar el rol de administrador
        $admin->assignRole('administrador');
    }
}
