<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntervalJour extends Model
{
    protected $table = 'interval_jours';
    protected $primaryKey = 'id_interval_jour';
    protected $fillable = [
        'libelle_interval_jour',
        'valeur_interval_jour',
    ];
    public function jours(): HasMany
    {
        return $this->hasMany(Jour::class, 'id_interval_jour', 'id_interval_jour');
    }
}
