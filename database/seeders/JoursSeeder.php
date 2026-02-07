<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JoursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define start and end dates (e.g., from today to 6 months ahead)
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addMonths(6);

        $jours = [];

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $jours[] = [
                'date_jour' => $date->format('Y-m-d'),
                'heure_debut_jour' => '08:00:00',
                'heure_fin_jour' => '21:00:00',
                'id_interval_jour' => 1, 
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        foreach (array_chunk($jours, 50) as $chunk) {
            DB::table('jours')->insertOrIgnore($chunk);
        }
    }
}
