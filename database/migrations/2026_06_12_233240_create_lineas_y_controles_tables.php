<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla para las Líneas/Rutas
        Schema::create('lineas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_linea')->unique(); // Ej: 826
            $table->string('origen'); // Ej: Ceja
            $table->string('destino'); // Ej: Zona Sur
            $table->string('estado')->default('Activo');
            $table->timestamps();
        });

        // Tabla para el Personal de Control (Relojeros)
        Schema::create('controles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // Para enlazar con la tabla de usuarios (login de la app)
            $table->string('ci')->unique(); // Servirá como su usuario predeterminado
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('celular')->nullable();
            $table->text('direccion')->nullable();
            $table->string('foto_path')->nullable();
            $table->string('estado')->default('Activo');
            $table->timestamps();

            // Relación con la tabla users de Laravel
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controles');
        Schema::dropIfExists('lineas');
    }
};