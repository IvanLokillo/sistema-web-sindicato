<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conductor extends Model
{
    use HasFactory;

    protected $table = 'conductores';

    protected $fillable = [
        'nombres',
        'apellidos',
        'ci',
        'celular',
        'propietario_id',
        'estado'
    ];

    // Relación: Un conductor es contratado por un Socio (Propietario)
    public function propietario()
    {
        return $this->belongsTo(User::class, 'propietario_id');
    }
}
