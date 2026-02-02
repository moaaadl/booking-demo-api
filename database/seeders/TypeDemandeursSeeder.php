<?php

namespace Database\Seeders;

use App\Models\TypeDemandeur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeDemandeursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TypeDemandeur::insert([
            [
                "id_type_demandeur" => 1,
                "libelle_type_demandeur" => "client"
            ],
            [
                "id_type_demandeur" => 2,
                "libelle_type_demandeur" => "passagé"
            ]
            ]);
    }
}
