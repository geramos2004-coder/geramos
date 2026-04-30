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
        Schema::table('ordens', function (Blueprint $table) {
            $table->dropForeign(['ID_Mesa']);

            // Luego elimina la columna
            $table->dropColumn('ID_Mesa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordens', function (Blueprint $table) {
            $table->unsignedBigInteger('ID_Mesa')->nullable();
            $table->foreign('ID_Mesa')->references('ID_Mesa')->on('mesas')->onDelete('cascade');
        });
    }
};
