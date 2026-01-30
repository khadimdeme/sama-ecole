<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    protected $fillable = ['libelle', 'ecole_id'];

    public function ecole() { return $this->belongsTo(Ecole::class); }
    public function classes() { return $this->hasMany(Classe::class); }
}
