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
        Schema::create('detalle_ordens', function (Blueprint $table) {
            $table->id('ID_Detalle');
            $table->integer('Cantidad');
            $table->decimal('Precio', 11, 2);
            $table->unsignedBigInteger('ID_Orden');
            $table->unsignedBigInteger('ID_Platillo');

            $table->foreign('ID_Orden')->references('ID_Orden')->on('ordens')->onDelete('cascade');
            $table->foreign('ID_Platillo')->references('ID_Platillo')->on('platillos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_ordens');
    }
};
