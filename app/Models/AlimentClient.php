<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlimentClient extends Model
{
    protected $table = 'aliment_clients';
    protected $primaryKey = 'id_aliment_client';
    protected $fillable = [
        'id_client',
        'id_aliment',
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
        'date_aliment_client'
    ];

    public function aliment(){
        return $this->belongsTo(Aliment::class, 'id_aliment', 'id_aliment');
    }

    public function client(){
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }
}
