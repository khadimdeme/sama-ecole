<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ecole extends Model
{
    protected $table = 'ecoles';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    // ✅ RELATION ICI
    public function utilisateurs()
    {
        return $this->belongsToMany(
            Utilisateur::class,
            'utilisateurs_ecoles',
            'ecole_id',
            'utilisateur_id'
        );
    }
}