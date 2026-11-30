<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class GameCategoryController extends Controller
{
    public function index()
    {
        $locale = LaravelLocalization::getCurrentLocale();
        $published = ContentStatus::PUBLISHED->value;

        $categories = Category::query()
            ->where('section', 'game')
            ->where('is_active', true)
            ->with([
                'translations' => fn($query) => $query->where('locale', $locale),
                'media',
            ])
            ->withCount([
                'games as published_games_count' => function ($query) use ($locale, $published) {
                    $query->where('status', $published)
                        ->whereHas('translations', function ($q) use ($locale, $published) {
                            $q->where('locale', $locale)
                                ->where('status', $published);
                        });
                },
                'followers',
            ])
            ->whereHas('translations', fn($query) => $query->where('locale', $locale))
            ->orderBy('sort_order')
            ->get();

        return view('game_categories.index', compact('categories'));
    }
}
