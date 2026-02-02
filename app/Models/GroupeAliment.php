<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupeAliment extends Model
{
    protected $table = 'groupe_aliments';
    protected $primaryKey = 'id_groupe_aliment';
    protected $fillable = [
        'nom_groupe_aliment'
    ];

    public function aliments(){
        return $this->hasMany(Aliment::class, 'id_groupe_aliment', 'id_groupe_aliment');
    }
}
