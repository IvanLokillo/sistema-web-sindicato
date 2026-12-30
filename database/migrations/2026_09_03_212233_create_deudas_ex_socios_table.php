<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deudas_ex_socios', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_original'); // El código que tenía al irse
            $table->string('nombre_completo');
            $table->string('ci');
            $table->string('placa')->nullable();
            $table->decimal('monto_deuda', 10, 2);
            $table->text('detalle_deuda')->nullable(); // Ej: "3 Hojas de ruta + 2 Cuotas mensuales"
            
            // Estado del registro
            $table->enum('estado', ['pendiente', 'pagado'])->default('pendiente');
            
            // Auditoría de quién registró la baja y quién cobró
            $table->foreignId('eliminado_por_user_id')->nullable()->constrained('users');
            $table->foreignId('cobrado_por_user_id')->nullable()->constrained('users');
            $table->timestamp('fecha_pago')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deudas_ex_socios');
    }
};