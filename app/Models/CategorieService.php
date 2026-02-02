<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategorieService extends Model
{
    protected $primaryKey = 'id_categorie_service';
    protected $table = 'categorie_services';

    protected $fillable = [
        'code_categorie_service',
        'libelle_categorie_service',
        'couleur_categorie_service',
        'actif_categorie_service'
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'id_categorie_service', 'id_categorie_service');
    }
}
