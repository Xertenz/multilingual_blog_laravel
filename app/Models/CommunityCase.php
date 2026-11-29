<?php

namespace App\Models;

use App\Enums\CommunityCaseStatus;
use App\Enums\ModerationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Auth;

class CommunityCase extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'moderation_status' => ModerationStatus::class,
        'case_status' => CommunityCaseStatus::class,
    ];

    public function scopeApprovedForCurrentLocale(Builder $query): Builder
    {
        return $query->where('moderation_status', 'approved')
            ->where('locale', app()->getLocale());
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id')
            ->where('section', 'community_case');
    }

    /**
     * تأكد من مطابقة أسماء أعمدة جدول pivot (مثلاً community_case_id و tag_id أو community_case_tag_id)
     */
    /*
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'community_case_tag',
            'community_case_id',
            'tag_id'
        )->where('tags.section', 'community_case')
            ->withTimestamps();
    }
    */

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable', 'taggables')
            ->where('tags.section', 'community_case')
            ->withTimestamps();
    }

    public function activeTags()
    {
        return $this->tags()->where('tags.is_active', true);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function locations(): MorphMany
    {
        return $this->morphMany(Location::class, 'locatable');
    }

    public function votes(): MorphMany
    {
        return $this->morphMany(Vote::class, 'votable');
    }

    public function getScoreAttribute(): int
    {
        return (int) $this->votes()->sum('vote');
    }

    public function getUserVoteAttribute(): ?int
    {
        if (!Auth::check()) {
            return null;
        }

        $vote = $this->votes()->where('user_id', Auth::id())->first();

        return $vote ? (int) $vote->vote : null;
    }

    public function series(): MorphToMany
    {
        return $this->morphToMany(Series::class, 'seriesable', 'series_items')
            ->withPivot('sort_order')
            ->withTimestamps();
    }
}
