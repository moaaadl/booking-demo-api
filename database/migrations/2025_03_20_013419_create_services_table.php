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
        Schema::create('services', function (Blueprint $table) {
            $table->id('id_service');
            $table->string('code_service')->unique();
            $table->string('libelle_service')->unique();
            $table->string('couleur_service')->unique()->nullable();
            $table->foreignId('id_categorie_service')->constrained('categorie_services', 'id_categorie_service')->default(null);
            $table->decimal('prix_service', 10, 2);
            $table->integer('nombre_limite_reservation_service_par_intervalle')->default(1);
            $table->boolean('actif_service')->default(true);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
