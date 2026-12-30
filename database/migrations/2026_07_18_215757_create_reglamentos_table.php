<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('reglamentos', function (Blueprint $table) {
            $table->id();
            $table->text('descripcion'); // Ej: Conducir en estado de ebriedad, Falta de respeto, etc.
            $table->enum('categoria', ['Leve', 'Intermedia', 'Grave']);
            $table->boolean('activo')->default(true); // Por si a futuro una regla se anula
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reglamentos');
    }
};
