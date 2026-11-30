<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class ArticleCategoryController extends Controller
{
    public function index()
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();

        $categories = Category::where('section', 'article')
            ->where('is_active', true)
            ->with([
                'media',
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ])
            ->withCount(['articles as published_articles_count' => function ($query) use ($currentLocale) {
                $query->where('status', ContentStatus::PUBLISHED->value)
                    ->whereHas('translations', function ($q) use ($currentLocale) {
                        $q->where('locale', $currentLocale)
                            ->where('status', ContentStatus::PUBLISHED->value);
                    });
            }])
            ->whereHas('translations', function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            })
            ->orderBy('sort_order')
            ->get();

        return view('article_categories.index', compact('categories'));
    }
}
