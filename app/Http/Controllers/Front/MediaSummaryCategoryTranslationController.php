<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\CategoryTranslation;
use App\Models\MediaSummaryTranslation;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class MediaSummaryCategoryTranslationController extends Controller
{
    public function show(int $id, ?string $slug = null)
    {
        $category_trans = CategoryTranslation::with([
            'category' => function ($query) {
                $query->where('section', 'media_summary')->where('is_active', true);
            },
            'category.translations',
        ])->find($id);

        if (!$category_trans || !$category_trans->category) {
            return to_route('media-summaries.index');
        }

        $currentLocale = LaravelLocalization::getCurrentLocale();

        if ($category_trans->locale !== $currentLocale) {
            $targetTrans = $category_trans->category->translations
                ? $category_trans->category->translations->firstWhere('locale', $currentLocale)
                : null;

            if ($targetTrans) {
                return redirect()->route('media-summary-categories.show', [
                    'id'   => $targetTrans->id,
                    'slug' => $targetTrans->slug,
                ]);
            }

            return to_route('media-summaries.index')
                ->with('info', __('This category is not available in your language.'));
        }

        if (!empty($category_trans->slug) && $slug !== $category_trans->slug) {
            return redirect()->route('media-summary-categories.show', [
                'id'   => $category_trans->id,
                'slug' => $category_trans->slug,
            ], 301);
        }

        $categoryId = $category_trans->category->id;
        $published = ContentStatus::PUBLISHED->value;

        $relations = [
            'mediaSummary.media',
            'mediaSummary.category' => function ($query) {
                $query->where('section', 'media_summary')->where('is_active', true);
            },
            'mediaSummary.category.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'mediaSummary.tags' => function ($query) {
                $query->where('section', 'media_summary');
            },
            'mediaSummary.tags.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            //'mediaSummary.locations.translations',
        ];

        if (auth()->check()) {
            $relations[] = 'mediaSummary.currentUserReadingProgress';
        }
        $summaries = MediaSummaryTranslation::with($relations)
            ->where('locale', $currentLocale)
            ->where('status', $published)
            ->whereHas('mediaSummary', function ($q) use ($categoryId, $published) {
                $q->where('status', $published)
                    ->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('media_summaries.category', compact('category_trans', 'summaries'));
    }
}
