<?php

namespace App\Models;

use App\Enums\CaseStatus;
use App\Models\Concerns\HasReadingProgress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\App;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Models\Concerns\HasStandardMediaConversions;

class Article extends Model  implements HasMedia
{
    use InteractsWithMedia, HasFactory, HasStandardMediaConversions, HasReadingProgress;
    //protected $fillable = ['article_category_id', 'user_id', 'label', 'views', 'status'];
    protected $guarded = [];
    protected $casts = [
        'status' => \App\Enums\ContentStatus::class,
        'case_status' => CaseStatus::class,
    ];
    public function translations(): HasMany
    {
        return $this->hasMany(ArticleTranslation::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function reactions()
    {
        return $this->morphMany(Reaction::class, 'reactionable');
    }

    public function savedBy(): MorphToMany
    {
        return $this->morphToMany(
            User::class,
            'savable',
            'saved_items',
            'savable_id',
            'user_id',
            'id',
            'id'
        )->withTimestamps();
    }

    // 🖼️ تسجيل تحويلات صور المقالات للجودة والنقاء المتوافق مع باقي الموديولات
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->registerStandardMediaConversions(
            media: $media,
            coverCollections: ['featured_imgs'],
            contentCollections: ['content_imgs']
        );
    }


    public function scopeSearch(object $query, ?string $term, ?string $locale = null)
    {
        $cleanTerm = trim((string) $term);
        if ($cleanTerm === '') {
            return $query;
        }

        $cleanTerm = mb_substr($cleanTerm, 0, 100);
        $escapedTerm = addcslashes($cleanTerm, '%_\\');
        $targetLocale = $locale ?: (function_exists('app') ? app()->getLocale() : App::getLocale());

        return $query->whereHas('translations', function ($q) use ($escapedTerm, $targetLocale) {
            $q->where('locale', $targetLocale)
                ->where(function ($subQuery) use ($escapedTerm) {
                    $like = "%{$escapedTerm}%";
                    $subQuery->where('title', 'LIKE', $like)
                        ->orWhere('meta_description', 'LIKE', $like)
                        ->orWhere('description', 'LIKE', $like);
                });
        });
    }

    public function series(): MorphToMany
    {
        return $this->morphToMany(Series::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function suggestions(): MorphMany
    {
        return $this->morphMany(Suggestion::class, 'suggestable');
    }

    public function locations(): MorphMany
    {
        return $this->morphMany(Location::class, 'locatable');
    }

    public function timelines(): MorphMany
    {
        return $this->morphMany(Timeline::class, 'timelineable')
            ->orderBy('sort_order')
            ->orderBy('id');
    }















    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable', 'taggables')
            ->withTimestamps();
    }
}
