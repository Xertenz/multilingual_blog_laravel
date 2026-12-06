<?php

namespace App\Enums;

enum CaseStatus: string
{
    case UNSOLVED = 'unsolved';
    case ACTIVE   = 'active';
    case COLD     = 'cold';
    case SOLVED   = 'solved';

    public function label(): string
    {
        return match ($this) {
            self::UNSOLVED => __('Unsolved'),
            self::ACTIVE   => __('Active'),
            self::COLD     => __('Cold Case'),
            self::SOLVED   => __('Solved / Closed'),
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::UNSOLVED => 'bg-red-950/70 text-red-400 border-red-800/60',
            self::ACTIVE   => 'bg-amber-950/70 text-amber-400 border-amber-800/60',
            self::COLD     => 'bg-sky-950/70 text-sky-400 border-sky-800/60',
            self::SOLVED   => 'bg-emerald-950/70 text-emerald-400 border-emerald-800/60',
        };
    }
}
