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
        Schema::create('ordens', function (Blueprint $table) {
            $table->id('ID_Orden');
            $table->unsignedBigInteger('ID_Cliente');
            $table->unsignedBigInteger('ID_Mesa');
            $table->date('Fecha');
            $table->decimal('Total', 11, 2);
            $table->unsignedBigInteger('ID_Estado');

            $table->foreign('ID_Cliente')->references('ID_Cliente')->on('clientes');
            $table->foreign('ID_Mesa')->references('ID_Mesa')->on('mesas')->onDelete('cascade');
            $table->foreign('ID_Estado')->references('ID_Estado')->on('estad_ordens')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordens');
    }
};
