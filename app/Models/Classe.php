<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $fillable = [
        'libelle_classe', 'frais_mensuel', 'niveau_id', 'ecole_id'
    ];

    public function niveau() { return $this->belongsTo(Niveau::class); }
    public function ecole() { return $this->belongsTo(Ecole::class); }
    public function inscriptions() { return $this->hasMany(Inscription::class); }
}
