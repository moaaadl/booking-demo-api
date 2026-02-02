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
        Schema::create('categorie_services', function (Blueprint $table) {
            $table->id('id_categorie_service');
            $table->string('code_categorie_service')->unique();
            $table->string('libelle_categorie_service')->unique();
            $table->string('couleur_categorie_service')->unique()->nullable();
            $table->boolean('actif_categorie_service')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorie_services');
    }
};
