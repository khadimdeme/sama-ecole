<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\UserRole;

class UtilisateurEcole extends Model
{
    protected $table = 'utilisateurs_ecoles';

    protected $fillable = [
        'user_id',
        'ecole_id',
        'role',
        'actif',
    ];

    protected $casts = [
        'role' => UserRole::class,
        'actif' => 'boolean',
    ];
}
