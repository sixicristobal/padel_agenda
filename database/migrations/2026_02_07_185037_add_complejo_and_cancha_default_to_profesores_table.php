<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profesores', function (Blueprint $table) {
            $table->string('nombre_complejo')->nullable()->after('email');
            $table->unsignedBigInteger('id_cancha_default')->nullable()->after('nombre_complejo');
            $table->foreign('id_cancha_default')->references('id_cancha')->on('canchas')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('profesores', function (Blueprint $table) {
            $table->dropForeign(['id_cancha_default']);
            $table->dropColumn(['nombre_complejo', 'id_cancha_default']);
        });
    }
};
