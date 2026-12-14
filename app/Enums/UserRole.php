<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'Admin';
    case Mod = 'Mod';
    case Lehr = 'Lehr';
    case Stud = 'Stud';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administration',
            self::Mod => 'Moderation',
            self::Lehr => 'Lehrend',
            self::Stud => 'Studierend',
        };
    }
}
