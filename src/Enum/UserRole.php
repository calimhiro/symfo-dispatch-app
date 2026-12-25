<?php

namespace App\Enum;

enum UserRole: string
{
    case ADMIN = 'ROLE_ADMIN';
    case INSTRUCTOR = 'ROLE_INSTRUCTOR';
    case DISPATCHER = 'ROLE_DISPATCHER';
    case ENGINEER = 'ROLE_ENGINEER';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => "Administrateur",
            self::INSTRUCTOR => "Formateur",
            self::DISPATCHER => "Dispatcher",
            self::ENGINEER => "Bureau d'études",
        };
    }

    /**
     * Pratique pour les listes déroulantes dans EasyAdmin
     */
    public static function choices(): array
    {
        $choices = [];
        foreach (self::cases() as $case) {
            $choices[$case->label()] = $case;
        }
        return $choices;
    }
}
