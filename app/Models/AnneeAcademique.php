<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnneeAcademique extends Model
{
    protected $table = 'annee_academiques';

    protected $fillable = [
        'libelle', 'date_debut', 'date_fin', 'est_courante', 'ecole_id'
    ];

    public function ecole() { return $this->belongsTo(Ecole::class); }
    public function inscriptions() { return $this->hasMany(Inscription::class); }
}
