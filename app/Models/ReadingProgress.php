<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ReadingProgress extends Model
{
    public const COMPLETION_THRESHOLD = 95;

    protected $table = 'reading_progress';

    protected $fillable = [
        'user_id',
        'readable_type',
        'readable_id',
        'progress_percent',
        'is_completed',
        'last_position',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'progress_percent' => 'integer',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function readable(): MorphTo
    {
        return $this->morphTo();
    }

    public static function recordProgress(
        int $userId,
        Model $readable,
        int $percent,
        ?string $lastPosition = null
    ): self {
        $clampedPercent = max(0, min(100, $percent));

        $record = self::query()->firstOrNew([
            'user_id' => $userId,
            'readable_type' => $readable->getMorphClass(),
            'readable_id' => $readable->getKey(),
        ]);

        // الإبقاء على أقصى نسبة وصل إليها القارئ حتى لا ينخفض الشريط عند التمرير للأعلى
        $bestPercent = max((int) ($record->progress_percent ?? 0), $clampedPercent);
        $reachedThreshold = $bestPercent >= self::COMPLETION_THRESHOLD;
        $finalPercent = $reachedThreshold ? 100 : $bestPercent;

        $record->progress_percent = $finalPercent;
        $record->is_completed = (bool) $record->is_completed || $reachedThreshold;

        if ($record->is_completed && is_null($record->completed_at)) {
            $record->completed_at = now();
        }

        if (!is_null($lastPosition)) {
            $record->last_position = $lastPosition;
        }

        $record->save();

        return $record;
    }
}
