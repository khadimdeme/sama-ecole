<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    protected $fillable = [
        'reference', 'date', 'montant',
        'type_depense', 'mode_paiement',
        'justificatif', 'ecole_id'
    ];

    public function ecole() { return $this->belongsTo(Ecole::class); }
}
