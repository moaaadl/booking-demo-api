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
        Schema::create('valeur_nutritive_moyennes', function (Blueprint $table) {
            $table->id('id_valeur_nutritive_moyenne');
            $table->float('quantite_g', 2);
            $table->float('energie_kcal', 2);
            $table->float('energie_kj', 2);
            $table->float('proteines_g', 2);
            $table->float('lipides_g', 2);
            $table->float('acides_gras_s_g', 2);
            $table->float('acides_gras_mi_g', 2);
            $table->float('acides_gras_pi_g', 2);
            $table->float('cholesterol_mg', 2);
            $table->float('hydrates_de_carb_g', 2);
            $table->float('mono_disacchar_g', 2);
            $table->float('polysaccharides_g', 2);
            $table->float('fibres_g', 2);
            $table->float('eau_ml', 2);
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
        Schema::dropIfExists('valeur_nutritive_moyennes');
    }
};
