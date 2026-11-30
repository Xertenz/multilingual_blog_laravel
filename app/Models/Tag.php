<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\App;

class Tag extends Model
{
    protected $table = 'tags';

    protected $fillable = [
        'section',
        'user_id',
        'label',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(TagTranslation::class, 'tag_id');
    }

    public function currentTranslation(): HasOne
    {
        $locale = App::getLocale();

        return $this->hasOne(TagTranslation::class, 'tag_id')
            ->where('locale', $locale);
    }

    public function translate(?string $locale = null): ?TagTranslation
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
        if ($query->getModel()->getConnection()->getSchemaBuilder()->hasColumn($query->getModel()->getTable(), 'is_active')) {
            return $query->where('is_active', true);
        }

        return $query;
    }

    // علاقات اختيارية للعناصر عبر taggables
    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'taggable');
    }

    public function books(): MorphToMany
    {
        return $this->morphedByMany(Book::class, 'taggable');
    }

    public function games(): MorphToMany
    {
        return $this->morphedByMany(Game::class, 'taggable');
    }

    public function mediaSummaries(): MorphToMany
    {
        return $this->morphedByMany(MediaSummary::class, 'taggable');
    }
}
