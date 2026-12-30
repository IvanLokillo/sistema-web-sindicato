<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grupos', function (Blueprint $table) {
            $table->integer('limite_propietarios')->default(0)->after('logo_path');
            $table->integer('limite_conductores')->default(0)->after('limite_propietarios');
        });

        // Aprovechamos de añadir la relación real en la tabla socios
        Schema::table('socios', function (Blueprint $table) {
            $table->unsignedBigInteger('grupo_id')->nullable()->after('id');
            $table->string('estado')->default('Activo')->after('observaciones'); // Para manejar los 'Vacantes'
        });
    }

    public function down(): void
    {
        Schema::table('grupos', function (Blueprint $table) {
            $table->dropColumn(['limite_propietarios', 'limite_conductores']);
        });
        Schema::table('socios', function (Blueprint $table) {
            $table->dropColumn(['grupo_id', 'estado']);
        });
    }
};