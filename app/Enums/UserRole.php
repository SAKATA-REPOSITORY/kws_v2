<?php

namespace App\Enums;

enum UserRole: string
{
    case Superadmin = 'superadmin';
    case Admin = 'admin';

    /**
     * Get a human-readable Indonesian label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Superadmin => 'Superadmin',
            self::Admin => 'Admin Pengurus',
        };
    }

    /**
     * Get the badge color class for Tailwind.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Superadmin => 'bg-amber-100 text-amber-900 border-amber-300 dark:bg-amber-950/60 dark:text-amber-200 dark:border-amber-700/60',
            self::Admin => 'bg-emerald-100 text-emerald-900 border-emerald-300 dark:bg-emerald-950/60 dark:text-emerald-200 dark:border-emerald-700/60',
        };
    }
}
