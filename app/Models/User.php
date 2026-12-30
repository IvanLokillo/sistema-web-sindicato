<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'apellido', 'email', 'ci', 'celular', 'nickname', 'password', 'must_change_password'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Corregido: Si no tienes el modelo Module, usa la tabla directamente
    public function modules()
    {
        return $this->belongsToMany(User::class, 'module_user', 'user_id', 'module_name');
    }

    public function hasModule($moduleName)
    {
        // Validamos múltiples posibles nombres para el rol de administrador
        if ($this->hasAnyRole(['admin', 'Admin', 'Administrador', 'administrador'])) {
            return true;
        }

        return DB::table('module_user')
            ->where('user_id', $this->id)
            ->where('module_name', $moduleName)
            ->exists();
    }
}