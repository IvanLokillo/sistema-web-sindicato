<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('controles', function (Blueprint $table) {
            $table->foreignId('grupo_id')->nullable()->after('id')->constrained('grupos')->onDelete('cascade');
            $table->string('codigo_control')->unique()->nullable()->after('grupo_id');
        });
    }

    public function down(): void
    {
        Schema::table('controles', function (Blueprint $table) {
            $table->dropForeign(['grupo_id']);
            $table->dropColumn(['grupo_id', 'codigo_control']);
        });
    }
};