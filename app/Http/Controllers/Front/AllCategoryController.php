<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class AllCategoryController extends Controller
{
    public function index(Request $request)
    {
        $currentLocale = LaravelLocalization::getCurrentLocale() ?: app()->getLocale();

        $sectionsMeta = [
            'article' => [
                'label' => __('pages/categories/index.sections.article.label'),
                'count_label' => __('pages/categories/index.sections.article.count_label'),
                'show_route' => 'article-categories.show',
                'index_route' => 'article-categories.index',
            ],
            'book' => [
                'label' => __('pages/categories/index.sections.book.label'),
                'count_label' => __('pages/categories/index.sections.book.count_label'),
                'show_route' => 'book-categories.show',
                'index_route' => 'book-categories.index',
            ],
            'game' => [
                'label' => __('pages/categories/index.sections.game.label'),
                'count_label' => __('pages/categories/index.sections.game.count_label'),
                'show_route' => 'game-categories.show',
                'index_route' => 'game-categories.index',
            ],
            'media_summary' => [
                'label' => __('pages/categories/index.sections.media_summary.label'),
                'count_label' => __('pages/categories/index.sections.media_summary.count_label'),
                'show_route' => 'media-summary-categories.show',
                'index_route' => 'media-summary-categories.index',
            ],
        ];

        $selectedSection = $request->query('section');
        $targetSections = array_key_exists((string) $selectedSection, $sectionsMeta)
            ? [$selectedSection]
            : array_keys($sectionsMeta);

        $sectionRelationMap = [
            'article'       => 'articles as published_articles_count',
            'book'          => 'books as published_books_count',
            'game'          => 'games as published_games_count',
            'media_summary' => 'mediaSummaries as published_media_summaries_count',
        ];

        $countRelations = [];
        foreach ($targetSections as $sectionKey) {
            if (isset($sectionRelationMap[$sectionKey])) {
                $countRelations[$sectionRelationMap[$sectionKey]] = function ($query) use ($currentLocale) {
                    $query->where('status', ContentStatus::PUBLISHED->value)
                        ->whereHas('translations', function ($q) use ($currentLocale) {
                            $q->where('locale', $currentLocale)
                                ->where('status', ContentStatus::PUBLISHED->value);
                        });
                };
            }
        }

        $categoriesBySection = Category::whereIn('section', $targetSections)
            ->where('is_active', true)
            ->whereHas('translations', function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            })
            ->with([
                'media',
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ])
            ->withCount($countRelations)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('section');

        $groupedSections = [];
        $totalCategoriesCount = 0;

        foreach ($targetSections as $sectionKey) {
            $sectionCategories = $categoriesBySection->get($sectionKey, collect());
            $totalCategoriesCount += $sectionCategories->count();

            $groupedSections[$sectionKey] = [
                'meta' => $sectionsMeta[$sectionKey],
                'categories' => $sectionCategories,
            ];
        }

        return view('categories.index', compact(
            'groupedSections',
            'sectionsMeta',
            'selectedSection',
            'totalCategoriesCount'
        ));
    }
}
