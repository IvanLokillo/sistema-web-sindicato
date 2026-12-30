<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sindicatos', function (Blueprint $table) {
            if (!Schema::hasColumn('sindicatos', 'color_fondo')) {
                $table->string('color_fondo', 7)->default('#0f2c6b')->after('color_secundario');
            }
            if (!Schema::hasColumn('sindicatos', 'dia_inicio_aportes')) {
                $table->integer('dia_inicio_aportes')->default(1)->after('color_fondo');
            }
            if (!Schema::hasColumn('sindicatos', 'dia_fin_aportes')) {
                $table->integer('dia_fin_aportes')->default(5)->after('dia_inicio_aportes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sindicatos', function (Blueprint $table) {
            $table->dropColumn(['color_fondo', 'dia_inicio_aportes', 'dia_fin_aportes']);
        });
    }
};