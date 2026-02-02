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
        Schema::create('aliment_clients', function (Blueprint $table) {
            $table->id('id_aliment_client');
            $table->unsignedBigInteger('id_client');
            $table->foreign('id_client')->references('id_client')->on('clients');
            $table->unsignedBigInteger('id_aliment');
            $table->foreign('id_aliment')->references('id_aliment')->on('aliments');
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
            $table->float('fibres_g', 2);
            $table->float('eau_ml', 2);
            $table->date('date_aliment_client');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aliment_clients');
    }
};
