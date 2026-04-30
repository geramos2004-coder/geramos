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
        Schema::create('facturas', function (Blueprint $table) {
            $table->id('ID_Factura');
            $table->date('Fecha_Emision');
            $table->decimal('Total_Pago', 11, 2);
            $table->integer('Num_Factura');
            $table->unsignedBigInteger('ID_Orden');
            $table->unsignedBigInteger('ID_Cliente');

            $table->foreign('ID_Orden')->references('ID_Orden')->on('ordens')->onDelete('cascade');
            $table->foreign('ID_Cliente')->references('ID_Cliente')->on('clientes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
