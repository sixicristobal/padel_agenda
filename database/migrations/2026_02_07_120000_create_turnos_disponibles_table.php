<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('turnos_disponibles', function (Blueprint $table) {
            $table->id('id_turno');
            $table->unsignedBigInteger('id_profesor');
            $table->tinyInteger('dia_semana'); // 0=Domingo, 1=Lunes, ...
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->timestamps();
            $table->foreign('id_profesor')->references('id_profesor')->on('profesores')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos_disponibles');
    }
};
