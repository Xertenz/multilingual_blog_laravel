<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Book;
use App\Models\Category;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\MediaSummary;
use App\Models\User;
use App\Models\Comment;
use App\Models\Story;
use App\Models\StoryChapter;
use App\Models\Tag;
use App\Models\Timeline;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::morphMap([
            'user'                    => User::class,

            'article'                => Article::class,
            'book'                   => Book::class,
            'game'                   => Game::class,
            'media_summary'          => MediaSummary::class,
            'community_case'         => CommunityCase::class,

            'story'                  => Story::class,
            'story_chapter'          => StoryChapter::class,

            'category'               => Category::class,
            'tag'                    => Tag::class,

            'comment'                => Comment::class,

            'timeline'               => Timeline::class

        ]);
    }
}
