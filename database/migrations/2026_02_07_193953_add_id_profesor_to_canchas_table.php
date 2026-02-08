<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('canchas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_profesor')->nullable()->after('precio_alquiler_hora');
            $table->foreign('id_profesor')->references('id_profesor')->on('profesores')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('canchas', function (Blueprint $table) {
            $table->dropForeign(['id_profesor']);
            $table->dropColumn('id_profesor');
        });
    }
};
