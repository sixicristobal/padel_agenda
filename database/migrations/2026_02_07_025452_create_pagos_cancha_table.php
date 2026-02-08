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
        Schema::create('pagos_cancha', function (Blueprint $table) {
            $table->id('id_pago_cancha');
            $table->unsignedBigInteger('id_clase');
            $table->decimal('monto_alquiler', 10, 2);
            $table->boolean('pagado')->default(false);
            $table->timestamps();

            $table->foreign('id_clase')
                  ->references('id_clase')
                  ->on('clases')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos_cancha');
    }
};
