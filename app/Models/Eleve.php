<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    protected $fillable = [
        'nom', 'prenom', 'adresse', 'date_naissance',
        'sexe', 'tuteur_id', 'ecole_id'
    ];

    public function tuteur() { return $this->belongsTo(Tuteur::class); }
    public function ecole() { return $this->belongsTo(Ecole::class); }
    public function inscriptions() { return $this->hasMany(Inscription::class); }
}
