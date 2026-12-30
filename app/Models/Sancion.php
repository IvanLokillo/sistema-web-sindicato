<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sancion extends Model
{
    protected $table = 'sanciones';
    protected $fillable = ['socio_id', 'reglamento_id', 'fecha_sancion', 'observaciones'];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function reglamento()
    {
        return $this->belongsTo(Reglamento::class);
    }
}