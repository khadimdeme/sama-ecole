<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tuteur extends Model
{
    protected $fillable = ['nom', 'telephone', 'ecole_id'];

    public function ecole() { return $this->belongsTo(Ecole::class); }
    public function eleves() { return $this->hasMany(Eleve::class); }
}
