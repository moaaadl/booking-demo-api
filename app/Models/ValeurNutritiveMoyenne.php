<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValeurNutritiveMoyenne extends Model
{
    protected $table = 'valeur_nutritive_moyennes';
    protected $primaryKey = 'id_valeur_nutritive_moyenne';
    protected $fillable = [
        'quantite_g',
        'energie_kcal',
        'energie_kj',
        'proteines_g',
        'lipides_g',
        'acides_gras_s_g',
        'acides_gras_mi_g',
        'acides_gras_pi_g',
        'cholesterol_mg',
        'hydrates_de_carb_g',
        'mono_disacchar_g',
        'fibres_g',
        'eau_ml',
        'id_aliment'
    ];

    public function aliment(){
        return $this->belongsTo(Aliment::class, 'id_aliment', 'id_aliment');
    }
}
