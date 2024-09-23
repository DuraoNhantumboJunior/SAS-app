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
        Schema::table('users', function (Blueprint $table) {
            // Adiciona a coluna 'estado' com os valores 'Activo' e 'Desativo'
            $table->enum('estado', ['Activo', 'Desativo'])->default('Activo');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove a coluna 'estado' se for revertida a migration
            $table->dropColumn('estado');
        });
    }
};
