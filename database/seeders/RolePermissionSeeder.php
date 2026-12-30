<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Limpiar permisos existentes para evitar duplicados
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Crear Permisos
        Permission::firstOrCreate(['name' => 'gestion_usuarios']);
        Permission::firstOrCreate(['name' => 'ver_modulos']);
        Permission::firstOrCreate(['name' => 'crear_usuarios']); // Permiso extra para empleados

        // 3. Crear Roles
        $admin = Role::firstOrCreate(['name' => 'administrador']);
        $empleado = Role::firstOrCreate(['name' => 'empleado']);

        // 4. Asignar todo al admin
        $admin->syncPermissions(Permission::all());
        
        // 5. El empleado solo permisos limitados
        $empleado->syncPermissions(['ver_modulos', 'crear_usuarios']);
    }
}