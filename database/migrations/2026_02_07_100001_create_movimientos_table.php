<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id('id_movimiento');
            $table->date('fecha');
            $table->enum('tipo', ['Ingreso', 'Egreso']);
            $table->string('descripcion', 255)->nullable();
            $table->decimal('monto', 10, 2);
            $table->unsignedBigInteger('id_suscripcion')->nullable();
            $table->enum('metodo_pago', ['contado', 'cuota', 'transferencia'])->nullable();
            $table->unsignedBigInteger('id_profesor')->nullable();
            $table->timestamps();

            $table->foreign('id_suscripcion')->references('id_suscripcion')->on('suscripciones')->onDelete('set null');
            $table->foreign('id_profesor')->references('id_profesor')->on('profesores')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
