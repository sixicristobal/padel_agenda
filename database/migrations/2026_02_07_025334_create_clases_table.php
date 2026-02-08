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
        Schema::create('clases', function (Blueprint $table) {
            $table->id('id_clase');
            $table->unsignedBigInteger('id_profesor');
            $table->unsignedBigInteger('id_alumno');
            $table->unsignedBigInteger('id_cancha');
            $table->dateTime('fecha_hora');
            $table->integer('duracion_minutos');
            $table->enum('estado', ['Programada', 'Realizada', 'Ausente', 'Reprogramada'])->default('Programada');
            $table->unsignedBigInteger('id_clase_referencia')->nullable();
            $table->timestamps();

            $table->foreign('id_profesor')
                  ->references('id_profesor')
                  ->on('profesores')
                  ->onDelete('cascade');

            $table->foreign('id_alumno')
                  ->references('id_alumno')
                  ->on('alumnos')
                  ->onDelete('cascade');

            $table->foreign('id_cancha')
                  ->references('id_cancha')
                  ->on('canchas')
                  ->onDelete('cascade');

            $table->foreign('id_clase_referencia')
                  ->references('id_clase')
                  ->on('clases')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clases');
    }
};
