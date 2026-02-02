<?php

namespace Database\Seeders;

use App\Models\IntervalJour;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IntervalJoursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        IntervalJour::insert([
            [
                'id_interval_jour' => 1,
                'libelle_interval_jour' => '1h',
                'valeur_interval_jour' => 60,
            ],
            [
                'id_interval_jour' => 2,
                'libelle_interval_jour' => '1h 30min',
                'valeur_interval_jour' => 90,
            ],
            [
                'id_interval_jour' => 3,
                'libelle_interval_jour' => '2h',
                'valeur_interval_jour' => 120,
            ]
        ]);
    }
}
