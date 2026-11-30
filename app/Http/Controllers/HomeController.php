<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\BookTranslation;
use App\Models\Category;
use App\Models\GameTranslation;
use App\Models\MediaSummaryTranslation;
use Illuminate\Support\Facades\Cache;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class HomeController extends Controller
{
    public function index()
    {
        $locale = LaravelLocalization::getCurrentLocale();
        $published = ContentStatus::PUBLISHED->value;

        $data = Cache::remember("home_page_{$locale}", 600, function () use ($locale, $published) {
            $baseArticleQuery = Article::query()
                ->where('status', $published)
                ->whereHas('translations', function ($q) use ($locale, $published) {
                    $q->where('locale', $locale)->where('status', $published);
                })
                ->with([
                    'translations' => function ($q) use ($locale, $published) {
                        $q->where('locale', $locale)->where('status', $published);
                    },
                    'category' => function ($q) {
                        $q->where('section', 'article')->where('is_active', true);
                    },
                    'category.translations' => function ($q) use ($locale) {
                        $q->where('locale', $locale);
                    },
                    'author',
                    'media',
                ]);

            $featuredArticle = (clone $baseArticleQuery)
                ->latest()
                ->first();

            $articles = (clone $baseArticleQuery)
                ->when($featuredArticle, fn($q) => $q->where('id', '!=', $featuredArticle->id))
                ->latest()
                ->take(8)
                ->get();

            $categories = Category::query()
                ->where('section', 'article')
                ->where('is_active', true)
                ->whereHas('translations', function ($q) use ($locale) {
                    $q->where('locale', $locale);
                })
                ->with([
                    'translations' => function ($q) use ($locale) {
                        $q->where('locale', $locale);
                    },
                ])
                ->withCount([
                    'articles as published_articles_count' => function ($q) use ($locale, $published) {
                        $q->where('status', $published)
                            ->whereHas('translations', function ($tq) use ($locale, $published) {
                                $tq->where('locale', $locale)->where('status', $published);
                            });
                    },
                ])
                ->orderByDesc('published_articles_count')
                ->take(12)
                ->get();

            $latestMedia = MediaSummaryTranslation::query()
                ->where('locale', $locale)
                ->where('status', $published)
                ->whereHas('mediaSummary', fn($q) => $q->where('status', $published))
                ->with([
                    'mediaSummary.category' => function ($q) {
                        $q->where('section', 'media_summary')->where('is_active', true);
                    },
                    'mediaSummary.category.translations' => function ($q) use ($locale) {
                        $q->where('locale', $locale);
                    },
                    'mediaSummary.media',
                ])
                ->latest()
                ->take(4)
                ->get();

            $latestBooks = BookTranslation::query()
                ->where('locale', $locale)
                ->where('status', $published)
                ->whereHas('book', fn($q) => $q->where('status', $published))
                ->with([
                    'book.category' => function ($q) {
                        $q->where('section', 'book')->where('is_active', true);
                    },
                    'book.category.translations' => function ($q) use ($locale) {
                        $q->where('locale', $locale);
                    },
                    'book.media',
                    'media',
                    'author',
                ])
                ->latest()
                ->take(4)
                ->get();

            $latestGames = GameTranslation::query()
                ->where('locale', $locale)
                ->where('status', $published)
                ->whereHas('game', fn($q) => $q->where('status', $published))
                ->with([
                    'game.category' => function ($q) {
                        $q->where('section', 'game')->where('is_active', true);
                    },
                    'game.category.translations' => function ($q) use ($locale) {
                        $q->where('locale', $locale);
                    },
                    'game.media',
                    'media',
                ])
                ->latest()
                ->take(4)
                ->get();

            return compact(
                'featuredArticle',
                'articles',
                'categories',
                'latestMedia',
                'latestBooks',
                'latestGames'
            );
        });

        return view('home', $data);
    }
}
