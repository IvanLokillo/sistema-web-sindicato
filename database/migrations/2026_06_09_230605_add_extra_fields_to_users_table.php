<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::table('users', function (Blueprint $table) {
        $table->string('apellido')->after('name');
        $table->string('ci')->after('email');
        $table->string('celular')->after('ci');
        $table->string('nickname')->unique()->after('celular');
        $table->boolean('must_change_password')->default(true); // Seguridad extra
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
