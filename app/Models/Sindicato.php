<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sindicato extends Model
{
    use HasFactory;

    protected $table = 'sindicatos';

    protected $fillable = [
        'nombre',
        'logo',
        'color_primario',
        'color_secundario',
        'monto_aporte',
        'monto_hoja_ruta',
        'dia_inicio_aportes',
        'dia_fin_aportes',
    ];
}