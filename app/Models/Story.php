<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\HasReadingProgress;
use App\Models\Concerns\HasStandardMediaConversions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Story extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, HasStandardMediaConversions, HasReadingProgress;

    protected $fillable = [
        'user_id',
        'category_id',
        'type',
        'locale',
        'title',
        'slug',
        'synopsis',
        'status',
        'rejection_reason',
        'is_completed',
        'views',
        'published_at',
        'notification_sent_at',
    ];

    protected $casts = [
        'status'               => ContentStatus::class,
        'is_completed'         => 'boolean',
        'views'                => 'integer',
        'published_at'         => 'datetime',
        'notification_sent_at' => 'datetime',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover_imgs')->singleFile();
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(StoryChapter::class)->orderBy('chapter_number');
    }

    public function publishedChapters(): HasMany
    {
        return $this->hasMany(StoryChapter::class)
            ->where('status', ContentStatus::PUBLISHED->value)
            ->orderBy('chapter_number');
    }

    // Scopes مساعدة
    public function scopePublished(object $query)
    {
        return $query->where('status', ContentStatus::PUBLISHED->value);
    }

    public function scopeShortStories(object $query)
    {
        return $query->where('type', 'short_story');
    }

    public function scopeNovels(object $query)
    {
        return $query->where('type', 'novel');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->registerStandardMediaConversions(
            media: $media,
            coverCollections: ['cover_imgs'],
            contentCollections: []
        );
    }
}
