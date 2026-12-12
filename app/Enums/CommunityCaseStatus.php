<?php

namespace App\Enums;

enum CommunityCaseStatus: string
{
    case OPEN = 'open';
    case COLD_CASE = 'cold_case';
    case DEVELOPING = 'developing';
    case SOLVED = 'solved';
    case CLOSED = 'closed';

    public function label(): string
    {
        return __('enums/community_case_status.' . $this->value);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::OPEN => 'bg-emerald-950/60 text-emerald-400 border-emerald-800/40',
            self::COLD_CASE => 'bg-cyan-950/60 text-cyan-400 border-cyan-800/40',
            self::DEVELOPING => 'bg-amber-950/60 text-amber-400 border-amber-800/40',
            self::SOLVED => 'bg-blue-950/60 text-blue-400 border-blue-800/40',
            self::CLOSED => 'bg-slate-800 text-gray-400 border-slate-700',
        };
    }
}
