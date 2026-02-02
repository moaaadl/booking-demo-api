<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::insert([
            [
                "id_role" => 1,
                "code_role" => "administrateur",
                "libelle_role" => "administrateur"
            ],
            [
                "id_role" => 2,
                "code_role" => "client",
                "libelle_role" => "client"
            ]
        ]);
    }
}
