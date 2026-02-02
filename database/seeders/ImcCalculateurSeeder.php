<?php

namespace Database\Seeders;

use App\Models\ImcCalculateur;
use Illuminate\Database\Seeder;

class ImcCalculateurSeeder extends Seeder 
{
    public function run()
    {
        $categories = [
            
        [
            'valeur_imc_minimum' => 0,
            'valeur_imc_maximum' => 18.4,
            'categorie_imc' => 'Insuffisance pondérale',
            'couleur' => 'blue',
            'remarque_resultat' => 'Risque accru de problèmes de santé',
            'conseils' => 'Consultez un nutritionniste pour évaluer votre alimentation et prendre du poids de manière saine'
        ],
        [
            'valeur_imc_minimum' => 18.5,
            'valeur_imc_maximum' => 24.9,
            'categorie_imc' => 'Poids normal',
            'couleur' => 'green',
            'remarque_resultat' => 'Poids santé - Risque moindre de problèmes de santé',
            'conseils' => 'Maintenez vos bonnes habitudes alimentaires et une activité physique régulière'
        ],
        [
            'valeur_imc_minimum' => 25,
            'valeur_imc_maximum' => 29.9,
            'categorie_imc' => 'Surpoids',
            'couleur' => 'yellow',
            'remarque_resultat' => 'Risque accru de problèmes de santé',
            'conseils' => 'Envisagez de modifier votre alimentation et d\'augmenter votre activité physique'
        ],
        [
            'valeur_imc_minimum' => 30,
            'valeur_imc_maximum' => 34.9,
            'categorie_imc' => 'Obésité classe I',
            'couleur' => 'orange',
            'remarque_resultat' => 'Risque élevé de problèmes de santé (diabète, hypertension, etc.)',
            'conseils' => 'Consultez un professionnel de santé pour établir un plan de perte de poids'
        ],
        [
            'valeur_imc_minimum' => 35,
            'valeur_imc_maximum' => 39.9,
            'categorie_imc' => 'Obésité classe II',
            'couleur' => 'red',
            'remarque_resultat' => 'Risque très élevé de problèmes de santé graves',
            'conseils' => 'Une prise en charge médicale est recommandée pour perdre du poids'
        ],
        [
            'valeur_imc_minimum' => 40,
            'valeur_imc_maximum' => 100,
            'categorie_imc' => 'Obésité classe III',
            'couleur' => 'red',
            'remarque_resultat' => 'Risque extrêmement élevé de problèmes de santé graves',
            'conseils' => 'Une prise en charge médicale urgente est nécessaire'
        ]
            // Ajoutez les autres catégories (surpoids, obésité modérée, etc.)
        ];

        foreach ($categories as $categorie) {
            ImcCalculateur::create($categorie);
        }
    }
}