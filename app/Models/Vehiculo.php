<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';

    protected $fillable = [
        'placa', 'marca', 'modelo', 'user_id', 'estado'
    ];

    // Relación: Un vehículo pertenece a un Socio (Propietario)
    public function propietario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}