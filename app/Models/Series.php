<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\App;

class Series extends Model
{
    protected $table = 'series';

    protected $fillable = ['user_id', 'label', 'status'];

    protected $casts = [
        'status' => ContentStatus::class,
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function translations(): HasMany
    {
        return $this->hasMany(SeriesTranslation::class, 'series_id');
    }
    public function currentTranslation(): HasOne
    {
        $currentLocale = App::getLocale();
        return $this->hasOne(SeriesTranslation::class)->where('locale', $currentLocale);
    }



    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('series_items.sort_order', 'asc');
    }
    public function communityCases(): MorphToMany
    {
        return $this->morphedByMany(CommunityCase::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('series_items.sort_order', 'asc');
    }
    public function books(): MorphToMany
    {
        return $this->morphedByMany(Book::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('series_items.sort_order', 'asc');
    }
    public function games(): MorphToMany
    {
        return $this->morphedByMany(Game::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('series_items.sort_order', 'asc');
    }
    public function mediaSummaries(): MorphToMany
    {
        return $this->morphedByMany(MediaSummary::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('series_items.sort_order', 'asc');
    }
}
