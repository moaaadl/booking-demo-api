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
        Schema::create('aliments', function (Blueprint $table) {
            $table->id('id_aliment');
            $table->string('nom_aliment');
            $table->longText('description_aliment')->nullable(true);
            $table->longText('ingredients_base')->nullable(true);
            $table->string('mode_cuisson_aliment')->nullable(true);
            $table->string('mode_consommation_aliment')->nullable(true);
            $table->string('image_aliment')->nullable(true);
            $table->unsignedBigInteger('id_groupe_aliment');
            $table->foreign('id_groupe_aliment')->references('id_groupe_aliment')->on('groupe_aliments');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aliments');
    }
};
