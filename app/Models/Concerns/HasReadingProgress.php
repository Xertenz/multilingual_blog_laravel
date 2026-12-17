<?php

namespace App\Models\Concerns;

use App\Models\ReadingProgress;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasReadingProgress
{
    public function readingProgress(): MorphMany
    {
        return $this->morphMany(ReadingProgress::class, 'readable');
    }

    public function currentUserReadingProgress(?int $userId = null): MorphOne
    {
        $resolvedUserId = $userId ?? auth()->id();

        return $this->morphOne(ReadingProgress::class, 'readable')
            ->where('user_id', $resolvedUserId ?? 0);
    }

    public function readingProgressPercentFor(?int $userId = null): int
    {
        $resolvedUserId = $userId ?? auth()->id();

        if (!$resolvedUserId) {
            return 0;
        }

        if ($this->relationLoaded('currentUserReadingProgress')) {
            return (int) ($this->currentUserReadingProgress?->progress_percent ?? 0);
        }

        if ($this->relationLoaded('readingProgress')) {
            return (int) ($this->readingProgress->firstWhere('user_id', $resolvedUserId)?->progress_percent ?? 0);
        }

        return (int) ($this->currentUserReadingProgress($resolvedUserId)->value('progress_percent') ?? 0);
    }
}
