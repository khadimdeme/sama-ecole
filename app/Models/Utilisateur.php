<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class Utilisateur extends Authenticatable
{
    protected $table = 'utilisateurs';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'email',
        'password_hash',
        'nom',
        'prenom',
        'actif',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token', // ✅ AJOUT ICI
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }
    public function ecoles()
{
    return $this->belongsToMany(
        Ecole::class,
        'utilisateurs_ecoles',
        'utilisateur_id',
        'ecole_id'
    );
}

}