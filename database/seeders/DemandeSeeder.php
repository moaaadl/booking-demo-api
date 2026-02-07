<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemandeSeeder extends Seeder
{
    public function run(): void
    {
        // 1. satisfies foreign keys for 'jours' and 'type_demandeurs'
        DB::table('interval_jours')->updateOrInsert(['id_interval_jour' => 1], ['libelle_interval_jour' => '30 min']);
        DB::table('jours')->updateOrInsert(['id_jour' => 1], [
            'date_jour' => '2026-02-05',
            'heure_debut_jour' => '08:00',
            'heure_fin_jour' => '20:00',
            'id_interval_jour' => 1
        ]);
        DB::table('type_demandeurs')->updateOrInsert(['id_type_demandeur' => 1], ['libelle_type_demandeur' => 'Client']);

        // 2. Clear old demands to avoid duplicates
        DB::table('demande_reservations')->delete();

        // 3. Insert Demandes (Notice: no prix_service here, it's in your other seeder!)
        DB::table('demande_reservations')->insert([
            [
                'id_status_demande' => 1,
                'nom_client_demande_reservation' => 'Amrani',
                'prenom_client_demande_reservation' => 'Sanaa',
                'telephone_client_demande_reservation' => '0600000000',
                'id_service' => 1, // Matches 'massage' (250 DH)
                'id_jour' => 1,
                'id_type_demandeur' => 1,
                'date_demande_reservation' => '2026-02-04',
                'horaire_debut_demande_reservation' => '10:00',
                'horaire_fin_demande_reservation' => '11:00',
                'code_demande_reservation' => 'DEM-771',
                'created_at' => now(),
            ],
            [
                'id_status_demande' => 2,
                'nom_client_demande_reservation' => 'Berrada',
                'prenom_client_demande_reservation' => 'Yassine',
                'telephone_client_demande_reservation' => '0600000006',
                'id_service' => 3, // Matches 'manucure' (150 DH)
                'id_jour' => 1,
                'id_type_demandeur' => 1,
                'date_demande_reservation' => '2026-02-05',
                'horaire_debut_demande_reservation' => '14:30',
                'horaire_fin_demande_reservation' => '15:15',
                'code_demande_reservation' => 'RES-822',
                'created_at' => now(),
            ],
            [
                'id_status_demande' => 1,
                'nom_client_demande_reservation' => 'Lebouy',
                'prenom_client_demande_reservation' => 'Moaad',
                'telephone_client_demande_reservation' => '0601010101',
                'id_service' => 2, // Matches 'manucure' (150 DH)
                'id_jour' => 1,
                'id_type_demandeur' => 1,
                'date_demande_reservation' => '2026-02-05',
                'horaire_debut_demande_reservation' => '08:00',
                'horaire_fin_demande_reservation' => '09:00',
                'code_demande_reservation' => 'RES-100',
                'created_at' => now(),
            ],
        ]);
    }
}