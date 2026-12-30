<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Control extends Model
{
    use HasFactory;

    protected $table = 'controles';

    protected $fillable = [
        'grupo_id',
        'codigo_control',
        'ci',
        'nombres',
        'apellidos',
        'celular',
        'direccion',
        'foto_path',
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }
}