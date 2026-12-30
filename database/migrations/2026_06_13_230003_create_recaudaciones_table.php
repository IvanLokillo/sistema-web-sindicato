<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recaudaciones', function (Blueprint $table) {
            $table->id();
            
            // Tipo de cobro: 'hoja_ruta' (25 Bs) o 'aporte_conductor' (15 Bs)
            $table->string('tipo_transaccion'); 
            
            // Relaciones (nullable porque dependen del tipo de cobro)
            $table->foreignId('socio_id')->nullable()->constrained('socios')->nullOnDelete();
            $table->foreignId('vehiculo_id')->nullable()->constrained('vehiculos')->nullOnDelete();
            $table->foreignId('conductor_id')->nullable()->constrained('conductores')->nullOnDelete();
            
            // Usuario del sistema que hizo el cobro (el cajero)
            $table->foreignId('cajero_id')->nullable()->constrained('users')->nullOnDelete();

            // Datos del recibo
            $table->decimal('monto', 8, 2);
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento'); // Generalmente 7 días después
            $table->string('numero_recibo')->unique(); // Para imprimir en el comprobante
            $table->string('estado')->default('valido'); // valido, anulado, expirado
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recaudaciones');
    }
};