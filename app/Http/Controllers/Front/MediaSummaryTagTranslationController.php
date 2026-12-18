<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\MediaSummaryTranslation;
use App\Models\TagTranslation;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class MediaSummaryTagTranslationController extends Controller
{
    public function show(int $id, ?string $slug = null)
    {
        $tag_trans = TagTranslation::with([
            'tag' => function ($query) {
                $query->where('section', 'media_summary');
            },
            'tag.translations',
        ])->find($id);

        if (!$tag_trans || !$tag_trans->tag) {
            return to_route('media-summaries.index');
        }

        $currentLocale = LaravelLocalization::getCurrentLocale();

        if ($tag_trans->locale !== $currentLocale) {
            $targetTrans = $tag_trans->tag->translations
                ? $tag_trans->tag->translations->firstWhere('locale', $currentLocale)
                : null;

            if ($targetTrans) {
                return redirect()->route('media-summary-tags.show', [
                    'id'   => $targetTrans->id,
                    'slug' => $targetTrans->slug,
                ]);
            }

            return to_route('media-summaries.index')
                ->with('info', __('This tag is not available in your language.'));
        }

        if (!empty($tag_trans->slug) && $slug !== $tag_trans->slug) {
            return redirect()->route('media-summary-tags.show', [
                'id'   => $tag_trans->id,
                'slug' => $tag_trans->slug,
            ], 301);
        }

        $tagId = $tag_trans->tag_id ?? $tag_trans->tag->id;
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
            ->whereHas('mediaSummary', function ($q) use ($tagId, $published) {
                $q->where('status', $published)
                    ->whereHas('tags', function ($tagQuery) use ($tagId) {
                        $tagQuery->where('tags.id', $tagId)
                            ->where('tags.section', 'media_summary');
                    });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('media_summaries.tag', compact('tag_trans', 'summaries'));
    }
}
