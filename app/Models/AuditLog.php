<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['user_id', 'action', 'created_at'];
    public $timestamps = false;

    // Relación para saber quién hizo la acción
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}