<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = [
        'mois', 'montant_a_payer', 'montant_paye',
        'date_paiement', 'date_echeance', 'statut',
        'reference', 'inscription_id', 'ecole_id'
    ];

    public function inscription() { return $this->belongsTo(Inscription::class); }
    public function ecole() { return $this->belongsTo(Ecole::class); }
}
