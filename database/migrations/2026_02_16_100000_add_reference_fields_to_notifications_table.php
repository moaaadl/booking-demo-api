<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('id_demande_reservation')->nullable()->after('id_client');
            $table->foreign('id_demande_reservation')
                  ->references('id_demande_reservation')
                  ->on('demande_reservations')
                  ->onDelete('set null');

            $table->unsignedBigInteger('id_reservation')->nullable()->after('id_demande_reservation');
            $table->foreign('id_reservation')
                  ->references('id_reservation')
                  ->on('reservations')
                  ->onDelete('set null');

            // Make read-tracking columns nullable (they start as null until the user reads)
            $table->date('date_lecutre_notification')->nullable()->change();
            $table->time('heure_lecture_notification')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['id_reservation']);
            $table->dropColumn('id_reservation');
            $table->dropForeign(['id_demande_reservation']);
            $table->dropColumn('id_demande_reservation');
        });
    }
};
