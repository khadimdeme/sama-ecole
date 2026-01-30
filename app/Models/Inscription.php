<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $fillable = [
        'matricule', 'date_inscription', 'frais_inscription',
        'frais_mensuel', 'statut', 'eleve_id',
        'classe_id', 'annee_academique_id', 'ecole_id'
    ];

    public function eleve() { return $this->belongsTo(Eleve::class); }
    public function classe() { return $this->belongsTo(Classe::class); }
    public function anneeAcademique() { return $this->belongsTo(AnneeAcademique::class); }
    public function ecole() { return $this->belongsTo(Ecole::class); }
    public function paiements() { return $this->hasMany(Paiement::class); }
}
