<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('control_recorridos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios')->cascadeOnDelete();
            $table->unsignedBigInteger('control_id');
            $table->foreignId('grupo_id')->nullable()->constrained('grupos')->nullOnDelete();
            $table->foreignId('linea_id')->nullable()->constrained('lineas')->nullOnDelete();

            $table->string('codigo_socio', 30);
            $table->string('tipo_socio', 30)->nullable(); // Propietario / Conductor
            $table->string('placa_registrada', 20);
            $table->string('numero_linea', 20)->nullable();

            $table->date('fecha_recorrido');
            $table->date('fecha_generacion_qr');
            $table->time('hora_generacion_qr');
            $table->unsignedBigInteger('timestamp_qr');
            $table->decimal('latitud_qr', 10, 7)->nullable();
            $table->decimal('longitud_qr', 10, 7)->nullable();
            $table->decimal('precision_gps_qr', 8, 2)->nullable();
            $table->dateTime('fecha_hora_escaneo');

            // 'cumplido' (dentro de línea y día correspondiente), 'observado' (fuera de línea/grupo o QR expirado)
            $table->string('estado_cumplimiento', 30)->default('cumplido');
            $table->text('observacion')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('control_recorridos');
    }
};