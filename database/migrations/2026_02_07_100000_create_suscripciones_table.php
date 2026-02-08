<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suscripciones', function (Blueprint $table) {
            $table->id('id_suscripcion');
            $table->unsignedBigInteger('id_profesor');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->enum('estado', ['Activa', 'Vencida', 'Suspendida'])->default('Activa');
            $table->decimal('monto', 10, 2);
            $table->timestamps();

            $table->foreign('id_profesor')
                  ->references('id_profesor')
                  ->on('profesores')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripciones');
    }
};
