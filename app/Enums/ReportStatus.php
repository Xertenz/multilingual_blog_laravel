<?php

namespace App\Enums;

enum ReportStatus: string
{
    case PENDING   = 'pending';
    case RESOLVED  = 'resolved';
    case DISMISSED = 'dismissed';

    public function label(): string
    {
        return __('reports.statuses.' . $this->value);
    }
}
