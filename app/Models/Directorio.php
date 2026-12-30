<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Directorio extends Model
{
    use HasFactory; // <-- Aquí faltaba el punto y coma (;)

    // Aquí le decimos a Laravel qué campos están permitidos para guardarse masivamente
    protected $fillable = [
        'gestion_inicio',
        'gestion_fin',
        'cargo',
        'nombre_persona',
    ];
}