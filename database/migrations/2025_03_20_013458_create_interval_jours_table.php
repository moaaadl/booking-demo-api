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
        Schema::create('interval_jours', function (Blueprint $table) {
            $table->id('id_interval_jour');
            $table->string('libelle_interval_jour');
            $table->integer('valeur_interval_jour');
            $table->timestamps();
        });
    }

   

    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interval_jours');
    }
};
