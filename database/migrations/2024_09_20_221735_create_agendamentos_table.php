<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sala_id');  
            $table->unsignedBigInteger('usuario_id');
            $table->string('tipo_evento');  
            $table->date('data');  
            $table->time('horario_inicio');  
            $table->time('horario_termino');  
            $table->boolean('recorrente')->default(false);  
            $table->enum('status', ['ativo', 'cancelado'])->default('ativo'); 
            $table->timestamps();
            $table->foreign('sala_id')->references('id')->on('salas')->onDelete('cascade');
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
