<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class MediaSummaryCategoryController extends Controller
{
    public function index()
    {
        $locale = LaravelLocalization::getCurrentLocale();
        $published = ContentStatus::PUBLISHED->value;

        $categories = Category::query()
            ->where('section', 'media_summary')
            ->where('is_active', true)
            ->with([
                'translations' => fn($query) => $query->where('locale', $locale),
                'media',
            ])
            ->withCount([
                'mediaSummaries as published_summaries_count' => function ($query) use ($locale, $published) {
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

        return view('media_summary_categories.index', compact('categories'));
    }
}
