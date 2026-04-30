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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id('ID_Pago');
            $table->decimal('Monto_Pago', 11, 2);
            $table->date('Fecha_Pago');
            $table->unsignedBigInteger('ID_Orden');
            $table->unsignedBigInteger('ID_Metodo_Pago');

            $table->foreign('ID_Orden')->references('ID_Orden')->on('ordens')->onDelete('cascade');
            $table->foreign('ID_Metodo_Pago')->references('ID_Metodo_Pago')->on('metodo_pagos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
