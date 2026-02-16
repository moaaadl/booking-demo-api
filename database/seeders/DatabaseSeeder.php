<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorieServicesSeeder::class,
            StatusDemandesSeeder::class,
            StatusReservationsSeeder::class,
            RolesSeeder::class,
            TypeDemandeursSeeder::class,
            UsersSeeder::class,
            ClientsSeeder::class,
            GroupeAlimentsSeeder::class,
            AlimentsSeeder::class,
            PortionsSeeder::class,
            ValeurNutritiveMoyennesSeeder::class,
            IntervalJoursSeeder::class,
            JoursSeeder::class,
            ServicesSeeder::class,
            ImcCalculateurSeeder::class,
            DemandeSeeder::class,
            TypeNotificationsSeeder::class,
            NotificationsSeeder::class,
        ]);
    }
}
