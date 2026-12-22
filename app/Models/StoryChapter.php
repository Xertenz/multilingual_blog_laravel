<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\HasReadingProgress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoryChapter extends Model
{
    use HasFactory, SoftDeletes, HasReadingProgress;

    protected $fillable = [
        'story_id',
        'chapter_number',
        'title',
        'slug',
        'content',
        'status',
        'rejection_reason',
        'views',
        'published_at',
    ];

    protected $casts = [
        'status'         => ContentStatus::class,
        'chapter_number' => 'integer',
        'views'          => 'integer',
        'published_at'   => 'datetime',
    ];

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function scopePublished(object $query)
    {
        return $query->where('status', ContentStatus::PUBLISHED->value);
    }
}
