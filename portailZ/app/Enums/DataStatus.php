<?php

namespace App\Enums;

enum DataStatus: string
{
    case EN_ATTENTE = 'en_attente';
    case VALIDE = 'valide';
    case REJETE = 'rejete';
    case PUBLIE = 'publie';

    public function label(): string
    {
        return match ($this) {
            self::EN_ATTENTE => __('data.status.en_attente'),
            self::VALIDE => __('data.status.valide'),
            self::REJETE => __('data.status.rejete'),
            self::PUBLIE => __('data.status.publie'),
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400',
            self::VALIDE => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400',
            self::REJETE => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400',
            self::PUBLIE => 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-400',
        };
    }
}
