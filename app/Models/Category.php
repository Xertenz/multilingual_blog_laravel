<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\App;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Category extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'categories';

    protected $fillable = [
        'section',
        'user_id',
        'label',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(CategoryTranslation::class, 'category_id');
    }

    public function currentTranslation(): HasOne
    {
        $locale = App::getLocale();

        return $this->hasOne(CategoryTranslation::class, 'category_id')
            ->where('locale', $locale);
    }

    public function translate(?string $locale = null): ?CategoryTranslation
    {
        $locale = $locale ?? App::getLocale();

        return $this->translations->where('locale', $locale)->first()
            ?? $this->translations->first();
    }

    public function followers(): MorphToMany
    {
        return $this->morphToMany(
            User::class,
            'followable',
            'follows',
            'followable_id',
            'user_id'
        )->withTimestamps();
    }

    public function scopeForSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    // علاقات اختيارية للوصول السريع لعناصر كل قسم حسب category_id
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'category_id');
    }

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'category_id');
    }

    public function communityCases(): HasMany
    {
        return $this->hasMany(CommunityCase::class, 'category_id');
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class, 'category_id');
    }

    public function mediaSummaries(): HasMany
    {
        return $this->hasMany(MediaSummary::class, 'category_id');
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class, 'category_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_imgs')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->nonQueued();
    }
}
