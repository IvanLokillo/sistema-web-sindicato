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
        Schema::create('sindicatos', function (Blueprint $table) {
            $table->id();
            // AQUI ESTA EL CAMBIO: agregamos ->nullable()
            $table->string('nombre')->nullable()->default('MINISUR');
            $table->string('logo_path')->nullable();

            // Colores por defecto (Los actuales de MINISUR)
            $table->string('color_primario')->default('#1a429b');
            $table->string('color_secundario')->default('#fbd214');
            $table->string('color_fondo')->default('#0f2c6b');

            // Datos legales e información
            $table->string('direccion')->nullable();
            $table->date('fecha_fundacion')->nullable();
            $table->string('personeria_juridica')->nullable();
            $table->string('afiliacion')->nullable();
            $table->string('ciudad')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sindicatos');
    }
};