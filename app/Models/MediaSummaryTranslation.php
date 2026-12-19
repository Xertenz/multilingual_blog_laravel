<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaSummaryTranslation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'status' => ContentStatus::class,
        'faqs' => 'array'
    ];

    public function mediaSummary()
    {
        return $this->belongsTo(MediaSummary::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
