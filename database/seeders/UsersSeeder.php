<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'first_name' => "rajaa",
                'last_name' => "essadik",
                'email' => "rajaaessadik@hotmail.com",
                'telephone' => '0663540235',
                'password' => Hash::make("BellacureRose25"),
                'id_role' => 1
            ]

        ]);

}
}