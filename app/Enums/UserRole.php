<?php

namespace App\Enums;

enum UserRole: string
{
    case Superadmin = 'superadmin';
    case KepalaKeluarga = 'kepala_keluarga';
    case Admin = 'admin';
    case User = 'user';

    /**
     * Get a human-readable Indonesian label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Superadmin => 'Superadmin',
            self::KepalaKeluarga => 'Kepala Keluarga',
            self::Admin => 'Admin Pengurus',
            self::User => 'Wargi Terdaftar',
        };
    }

    /**
     * Get the badge color class for Tailwind.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Superadmin => 'bg-amber-100 text-amber-900 border-amber-300 dark:bg-amber-950/60 dark:text-amber-200 dark:border-amber-700/60',
            self::KepalaKeluarga => 'bg-emerald-100 text-emerald-900 border-emerald-300 dark:bg-emerald-950/60 dark:text-emerald-200 dark:border-emerald-700/60',
            self::Admin => 'bg-teal-100 text-teal-900 border-teal-300 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-700/60',
            self::User => 'bg-zinc-100 text-zinc-800 border-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:border-zinc-700',
        };
    }
}
