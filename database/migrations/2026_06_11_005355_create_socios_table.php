<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('socios', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_socio'); // Propietario, Conductor
            $table->string('codigo')->unique();
            $table->string('nombre_completo');
            $table->string('ci');
            $table->date('fecha_ingreso')->nullable();
            $table->string('telefono')->nullable();
            $table->string('celular')->nullable();
            $table->string('direccion')->nullable();
            $table->string('grupo')->nullable(); // Ej: G12 Integración La Paz
            
            // Datos del Vehículo
            $table->string('vehiculo')->nullable();
            $table->string('placa')->nullable();
            $table->string('chasis')->nullable();
            $table->string('color')->nullable();
            $table->boolean('vehiculo_a_su_nombre')->default(false);
            $table->string('rua')->nullable();
            $table->boolean('doc_privado')->default(false);
            $table->boolean('poder')->default(false);
            
            // Otros
            $table->string('cod_garante')->nullable();
            $table->string('conyuge')->nullable();
            $table->string('serie')->nullable();
            $table->text('antecedentes')->nullable();
            $table->text('observaciones')->nullable();
            $table->boolean('bloqueado_aportes')->default(false);
            
            // Foto
            $table->string('foto_path')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('socios');
    }
};