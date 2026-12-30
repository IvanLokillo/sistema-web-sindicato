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
        Schema::create('sanciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('socio_id');
            $table->unsignedBigInteger('reglamento_id');
            $table->date('fecha_sancion');
            $table->text('observaciones')->nullable(); // Detalles específicos de lo que pasó

            // Claves foráneas
            $table->foreign('socio_id')->references('id')->on('socios')->onDelete('cascade');
            $table->foreign('reglamento_id')->references('id')->on('reglamentos')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sancions');
    }
};
