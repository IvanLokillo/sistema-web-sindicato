<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ControlRecorrido extends Model
{
    protected $table = 'control_recorridos';
    protected $guarded = [];

    public function socio()
    {
        return $this->belongsTo(Socio::class, 'socio_id');
    }

    public function control()
    {
        return $this->belongsTo(Control::class, 'control_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function linea()
    {
        return $this->belongsTo(Linea::class, 'linea_id');
    }
}