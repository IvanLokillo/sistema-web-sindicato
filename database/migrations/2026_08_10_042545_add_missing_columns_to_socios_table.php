<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('socios', function (Blueprint $table) {
            // Agregamos las columnas que causan el error. 
            // Las pongo como nullable() por si hay registros antiguos que no tengan este dato.
            $table->string('categoria_licencia')->nullable();
            $table->string('garante')->nullable();
            $table->string('tipo_combustible')->nullable();

            // Revisa si te falta alguna otra como 'tipo_combustible' y agrégala aquí también si es necesario.
        });
    }

    public function down(): void
    {
        Schema::table('socios', function (Blueprint $table) {
            $table->dropColumn(['categoria_licencia', 'garante']);
        });
    }
};
