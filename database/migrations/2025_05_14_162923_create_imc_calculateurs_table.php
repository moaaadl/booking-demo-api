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
       Schema::create('imc_calculateurs', function (Blueprint $table) {
        $table->id('id_imc_calculateur');
        $table->float('valeur_imc_minimum', 2);
        $table->float('valeur_imc_maximum', 2);
        $table->string('categorie_imc', 50); // Ex: "Poids normal"
        $table->string('couleur', 20); // Pour l'affichage visuel (ex: "success", "warning", etc.)
        $table->longText('remarque_resultat');
        $table->longText('conseils')->nullable();
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imc_calculateurs');
    }
};
