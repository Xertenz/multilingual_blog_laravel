<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Foundation\Auth\User as AuthenticatableUser;
use Illuminate\Notifications\Notifiable;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;

class User extends AuthenticatableUser implements Authenticatable, HasMedia
{
    use HasFactory, Notifiable, HasRoles, InteractsWithMedia;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'locale',
        'notifications_last_read_at',
        'reputation',
        'provider',
        'provider_id',
        'provider_avatar',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_admin'          => 'boolean',
    ];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function articleTranslations(): HasMany
    {
        return $this->hasMany(ArticleTranslation::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'user_id')
            ->where('section', 'article');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    /*
    public function favoriteCategories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'article_category_user', 'user_id', 'category_id')
            ->where('categories.section', 'article')
            ->withTimestamps();
    }
    */

    public function formattedRole(): Attribute
    {
        return Attribute::make(
            get: function () {
                $role = $this->roles->first();

                return $role ? ucwords(str_replace('-', ' ', $role->name)) : 'User';
            }
        );
    }

    public function mentionedInComments(): BelongsToMany
    {
        return $this->belongsToMany(
            Comment::class,
            'comment_user_mentions',
            'user_id',
            'comment_id'
        )->withTimestamps();
    }

    public function suggestions(): HasMany
    {
        return $this->hasMany(Suggestion::class, 'user_id');
    }

    public function votedSuggestions(): BelongsToMany
    {
        return $this->belongsToMany(Suggestion::class, 'suggestion_votes', 'user_id', 'suggestion_id')
            ->withTimestamps();
    }

    public function penalties(): HasMany
    {
        return $this->hasMany(Penalty::class);
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function activePenalty()
    {
        return $this->hasOne(Penalty::class)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest();
    }

    public function isBanned(): bool
    {
        return $this->activePenalty()->exists();
    }

    public function addReputation(int $points): void
    {
        if ($points <= 0) {
            return;
        }
        $this->increment('reputation', $points);
    }

    public function deductReputation(int $points): void
    {
        if ($points <= 0) {
            return;
        }
        $deductible = min($this->reputation, $points);
        if ($deductible > 0) {
            $this->decrement('reputation', $deductible);
        }
    }

    public function rank(): Attribute
    {
        return Attribute::make(
            get: function () {
                $points = (int) ($this->reputation ?? 0);

                return match (true) {
                    $points >= 1000 => 'Chief Investigator',
                    $points >= 500  => 'Senior Detective',
                    $points >= 150  => 'Investigator',
                    default         => 'Rookie',
                };
            }
        );
    }

    public function mediaSummeries(): HasMany
    {
        return $this->hasMany(MediaSummary::class, 'user_id');
    }

    public function mediaSummeryTranslations(): HasMany
    {
        return $this->hasMany(MediaSummaryTranslation::class, 'user_id');
    }

    // --- علاقات متابعة الفئات الموحدة ---

    public function followedArticleCategories(): MorphToMany
    {
        return $this->morphedByMany(Category::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('categories.section', 'article')
            ->withTimestamps();
    }

    public function followedBookCategories(): MorphToMany
    {
        return $this->morphedByMany(Category::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('categories.section', 'book')
            ->withTimestamps();
    }

    public function followedGameCategories(): MorphToMany
    {
        return $this->morphedByMany(Category::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('categories.section', 'game')
            ->withTimestamps();
    }

    public function followedMediaSummaryCategories(): MorphToMany
    {
        return $this->morphedByMany(Category::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('categories.section', 'media_summary')
            ->withTimestamps();
    }

    // --- علاقات متابعة الوسوم الموحدة ---

    public function followedArticleTags(): MorphToMany
    {
        return $this->morphedByMany(Tag::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('tags.section', 'article')
            ->withTimestamps();
    }

    public function followedBookTags(): MorphToMany
    {
        return $this->morphedByMany(Tag::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('tags.section', 'book')
            ->withTimestamps();
    }

    public function followedGameTags(): MorphToMany
    {
        return $this->morphedByMany(Tag::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('tags.section', 'game')
            ->withTimestamps();
    }

    public function followedMediaSummaryTags(): MorphToMany
    {
        return $this->morphedByMany(Tag::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->where('tags.section', 'media_summary')
            ->withTimestamps();
    }

    // --- متابعة الكتّاب ---

    public function authorFollowers(): MorphToMany
    {
        return $this->morphedByMany(User::class, 'followable', 'follows', 'followable_id', 'user_id')
            ->withTimestamps();
    }

    public function followingAuthors(): MorphToMany
    {
        return $this->morphedByMany(User::class, 'followable', 'follows', 'user_id', 'followable_id')
            ->withTimestamps();
    }

    public function follows(): HasMany
    {
        return $this->hasMany(Follow::class);
    }

    // --- العناصر المحفوظة ---

    public function savedArticles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'savable', 'saved_items', 'user_id', 'savable_id')
            ->withTimestamps();
    }

    public function savedBooks(): MorphToMany
    {
        return $this->morphedByMany(Book::class, 'savable', 'saved_items', 'user_id', 'savable_id')
            ->withTimestamps();
    }

    public function savedGames(): MorphToMany
    {
        return $this->morphedByMany(Game::class, 'savable', 'saved_items', 'user_id', 'savable_id')
            ->withTimestamps();
    }

    public function savedMediaSummaries(): MorphToMany
    {
        return $this->morphedByMany(MediaSummary::class, 'savable', 'saved_items', 'user_id', 'savable_id')
            ->withTimestamps();
    }

    // --- البلاغات ---

    public function submittedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function receivedReports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar_imgs')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 150, 150)
            ->sharpen(10)
            ->nonQueued();

        $this->addMediaConversion('medium')
            ->fit(Fit::Crop, 300, 300)
            ->nonQueued();
    }
}
