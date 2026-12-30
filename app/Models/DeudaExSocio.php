<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeudaExSocio extends Model
{
    use HasFactory;

    protected $table = 'deudas_ex_socios';

    protected $fillable = [
        'codigo_original',
        'nombre_completo',
        'ci',
        'placa',
        'monto_deuda',
        'detalle_deuda',
        'estado',
        'eliminado_por_user_id',
        'cobrado_por_user_id',
        'fecha_pago',
    ];

    public function usuarioElimino()
    {
        return $this->belongsTo(User::class, 'eliminado_por_user_id');
    }

    public function usuarioCobro()
    {
        return $this->belongsTo(User::class, 'cobrado_por_user_id');
    }
}