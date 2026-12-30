<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recaudacion extends Model
{
    use HasFactory;

    protected $table = 'recaudaciones';

    protected $fillable = [
        'tipo_transaccion', 'socio_id', 'vehiculo_id', 'conductor_id', 
        'cajero_id', 'monto', 'fecha_emision', 'fecha_vencimiento', 
        'numero_recibo', 'estado'
    ];

    public function socio() { return $this->belongsTo(Socio::class, 'socio_id'); }
    public function vehiculo() { return $this->belongsTo(Vehiculo::class, 'vehiculo_id'); }
    // Asumiendo que ya tienes un modelo Conductor. Si no, lo crearemos luego.
    public function conductor() { return $this->belongsTo(Conductor::class, 'conductor_id'); }
    public function cajero() { return $this->belongsTo(User::class, 'cajero_id'); }
}