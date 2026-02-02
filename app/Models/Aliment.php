<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aliment extends Model
{
    protected $table = 'aliments';
    protected $primaryKey = 'id_aliment';
    protected $fillable = [
        'nom_aliment',
        'ingredients_base',
        'mode_cuisson_aliment',
        'mode_consommation_aliment',
        'image_aliment',
        'id_groupe_aliment'
    ];

    public function groupeAliment(){
        return $this->belongsTo(GroupeAliment::class, 'id_groupe_aliment', 'id_groupe_aliment');
    }

    public function portions(){
        return $this->hasMany(Portion::class, 'id_aliment', 'id_aliment');
    }

    public function valeurNutritiveMoyennes(){
        return $this->hasMany(ValeurNutritiveMoyenne::class, 'id_aliment', 'id_aliment');
    }

    public function alimentClient(){
        return $this->hasMany(AlimentClient::class, 'id_aliment', 'id_aliment');
    }
}
