<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Socio extends Model
{
    use HasFactory;

    protected $guarded = []; // Permite guardar todos los campos

    // Esta función conecta al Socio con su Grupo
    public function grupoAsignado()
    {
        // Le decimos a Laravel: "Usa la columna grupo_id para buscar en la tabla Grupos"
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function sanciones()
    {
        // Esto le dice a Laravel que un Socio tiene muchas Sanciones
        return $this->hasMany(Sancion::class, 'socio_id');
    }

    // Dentro de app/Models/Sancion.php

    public function reglamento()
    {
        return $this->belongsTo(Reglamento::class, 'reglamento_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }
}
