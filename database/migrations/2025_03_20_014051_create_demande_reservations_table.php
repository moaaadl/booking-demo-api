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
        Schema::create('demande_reservations', function (Blueprint $table) {
            $table->id('id_demande_reservation');
            $table->string('code_demande_reservation');
            $table->foreignId('id_status_demande')->constrained('status_demandes', 'id_status_demande');
            $table->string('nom_client_demande_reservation');
            $table->string('prenom_client_demande_reservation');
            $table->string('telephone_client_demande_reservation');
            $table->date('date_demande_reservation');
            $table->time('horaire_debut_demande_reservation');
            $table->time('horaire_fin_demande_reservation');
            $table->text('commentaire_demande_reservation')->nullable();
            $table->decimal('prix_demande_reservation', 8, 2)->default(0);
            $table->foreignId('id_service')->constrained('services', 'id_service');
            $table->foreignId('id_jour')->constrained('jours', 'id_jour');
            $table->foreignId('id_type_demandeur')->constrained('type_demandeurs', 'id_type_demandeur');
            $table->foreignId('id_client')->nullable()->constrained('clients', 'id_client');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_reservations');
    }
};
