<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reglamento extends Model
{
    protected $fillable = ['descripcion', 'categoria', 'activo'];

    public function sanciones()
    {
        return $this->hasMany(Sancion::class);
    }
}