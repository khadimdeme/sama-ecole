<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case COMPTABLE = 'comptable';
    case SECRETAIRE = 'secretaire';
}