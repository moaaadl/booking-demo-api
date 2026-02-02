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
        Schema::create('portions', function (Blueprint $table) {
            $table->id('id_portion');
            $table->string('type_portion');
            $table->float('valeur_portion', 2);
            $table->string('image_portion');
            $table->unsignedBigInteger('id_aliment');
            $table->foreign('id_aliment')->references('id_aliment')->on('aliments');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portions');
    }
};
