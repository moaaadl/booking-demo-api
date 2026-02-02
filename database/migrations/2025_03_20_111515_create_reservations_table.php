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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id('id_reservation');
            $table->string('code_reservation');
            $table->foreignId('id_status_reservation')->constrained('status_reservations', 'id_status_reservation');
            $table->foreignId('id_client')->nullable()->constrained('clients', 'id_client');
            $table->foreignId('id_demande_reservation')->nullable()->constrained('demande_reservations','id_demande_reservation');
            $table->date('date_reservation');
            $table->time('horaire_debut_reservation');
            $table->time('horaire_fin_reservation');
            $table->text('commentaire_reservation')->nullable();
            $table->foreignId('id_service')->constrained('services', 'id_service');
            $table->decimal('prix_reservation', 8, 2)->default(0);
            $table->foreignId('id_jour')->constrained('jours', 'id_jour');
            // Champs pour les personnes non-clientes
            $table->string('nom_personne')->nullable();
            $table->string('prenom_personne')->nullable();
            $table->string('email_personne')->nullable();
            $table->string('telephone_personne')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
