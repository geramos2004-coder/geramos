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
        Schema::create('detalle_ingreds', function (Blueprint $table) {
            $table->id('ID_Detalle_Ingred');
            $table->unsignedBigInteger('ID_Ingrediente');
            $table->unsignedBigInteger('ID_Platillo');
            $table->decimal('Cantidad_Ingre', 11, 2);

            $table->foreign('ID_Ingrediente')->references('ID_Ingrediente')->on('ingredientes')->onDelete('cascade');
            $table->foreign('ID_Platillo')->references('ID_Platillo')->on('platillos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_ingreds');
    }
};
