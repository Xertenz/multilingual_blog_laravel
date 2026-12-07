<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Models\Concerns\HasStandardMediaConversions;

class MediaSummary extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasStandardMediaConversions;

    protected $guarded = [];

    protected $casts = [
        //'type' => MediaType::class,
        'status' => ContentStatus::class,
    ];

    // علاقة الترجمات
    public function translations()
    {
        return $this->hasMany(MediaSummaryTranslation::class);
    }

    // جلب ترجمة اللغة الحالية تلقائياً
    public function translation()
    {
        return $this->hasOne(MediaSummaryTranslation::class)->where('locale', app()->getLocale());
    }

    /*
    public function location()
    {
        return $this->belongsTo(ArticleLocation::class, 'article_location_id');
    }
    */

    // الربط مع الموقع الجغرافي
    public function locations(): MorphMany
    {
        return $this->morphMany(Location::class, 'locatable');
    }

    /*
    public function category(): BelongsTo
    {
        return $this->belongsTo(MediaSummaryCategory::class, 'media_summary_category_id');
    }
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            MediaSummaryTag::class,
            'media_summary_tag',
            'media_summary_id',
            'media_summary_tag_id'
        )->withTimestamps();
    }
    */

    public function reactions(): MorphMany
    {
        return $this->morphMany(Reaction::class, 'reactionable');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id')
            ->where('section', 'media_summary');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable', 'taggables')
            ->where('tags.section', 'media_summary')
            ->withTimestamps();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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

    public function series(): MorphToMany
    {
        return $this->morphToMany(Series::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        /*
        // 1. الحجم المصغر (Thumb)
        $this->addMediaConversion('thumb')
            ->fit(Fit::Contain, 150, 225) // استخدام Contain يحافظ على الأبعاد الأصلية بدون تشويش
            ->quality(90)
            ->format('webp')
            ->nonQueued();

        // 2. الحجم المتوسط (Medium) - لصفحة القائمة الرئيسية index
        $this->addMediaConversion('medium')
            ->fit(Fit::Contain, 400, 600) // يحافظ على النسبة والتفاصيل الحادة
            ->quality(92)
            ->format('webp')
            ->nonQueued();

        // 3. الحجم الكبير (Large) - لصفحة التفاصيل show
        $this->addMediaConversion('large')
            ->fit(Fit::Contain, 800, 1200) // يعطي مساحة كافية لتفاصيل الغلاف على الشاشات الكبيرة
            ->quality(95)                  // جودة عالية جداً تمنع أي ضغط مرئي أو تشويش
            ->format('webp')
            ->nonQueued();
        */

        $this->registerStandardMediaConversions(
            media: $media,
            coverCollections: ['featured_imgs'],
            contentCollections: ['content_imgs']
        );
    }
}
