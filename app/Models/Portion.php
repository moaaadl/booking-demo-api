<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portion extends Model
{
    protected $table = 'portions';
    protected $primaryKey = 'id_portion';
    protected $fillable = [
        'type_portion',
        'valeur_portion',
        'image_portion',
        'id_aliment'
    ];

    public function aliment(){
        return $this->belongsTo(Aliment::class, 'id_aliment', 'id_aliment');
    }

}
