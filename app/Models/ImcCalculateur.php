<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImcCalculateur extends Model
{
    protected $table = 'imc_calculateurs';
    
    protected $fillable = [
        'categorie_imc',
        'valeur_imc_minimum',
        'valeur_imc_maximum',
        'couleur',
        'remarque_resultat',
        'conseils'
    ];

    public static function trouverCategorie($imc)
{
    return self::where('valeur_imc_minimum', '<=', $imc)
        ->where('valeur_imc_maximum', '>=', $imc)
        ->firstOr(function() {
            return (object)[
                'categorie_imc' => 'Non classé',
                'couleur' => 'gray',
                'remarque_resultat' => 'Valeur IMC hors des plages standard',
                'conseils' => 'Consultez un professionnel de santé'
            ];
        });
}
}