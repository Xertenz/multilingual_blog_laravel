<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\GameTranslation;
use App\Models\TagTranslation;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class GameTagTranslationController extends Controller
{
    public function show(int $id, ?string $slug = null)
    {
        $tag_trans = TagTranslation::with([
            'tag' => function ($query) {
                $query->where('section', 'game');
            },
            'tag.translations',
        ])->find($id);

        if (!$tag_trans || !$tag_trans->tag) {
            return to_route('games.index');
        }

        $currentLocale = LaravelLocalization::getCurrentLocale();

        if ($tag_trans->locale !== $currentLocale) {
            $targetTrans = $tag_trans->tag->translations
                ? $tag_trans->tag->translations->firstWhere('locale', $currentLocale)
                : null;

            if ($targetTrans) {
                return redirect()->route('game-tags.show', [
                    'id'   => $targetTrans->id,
                    'slug' => $targetTrans->slug,
                ]);
            }

            return to_route('games.index')
                ->with('info', __('This tag is not available in your language.'));
        }

        if (!empty($tag_trans->slug) && $slug !== $tag_trans->slug) {
            return redirect()->route('game-tags.show', [
                'id'   => $tag_trans->id,
                'slug' => $tag_trans->slug,
            ], 301);
        }

        $tagId = $tag_trans->tag_id ?? $tag_trans->tag->id;
        $published = ContentStatus::PUBLISHED->value;

        $relations = [
            'game.category' => function ($query) {
                $query->where('section', 'game')->where('is_active', true);
            },
            'game.category.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'game.tags' => function ($query) {
                $query->where('section', 'game');
            },
            'game.tags.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'game.media',
            'game.translations',
        ];

        if (auth()->check()) {
            $relations[] = 'game.currentUserReadingProgress';
        }

        $games = GameTranslation::with($relations)
            ->where('locale', $currentLocale)
            ->where('status', $published)
            ->whereHas('game', function ($query) use ($tagId, $published) {
                $query->where('status', $published)
                    ->whereHas('tags', function ($q) use ($tagId) {
                        $q->where('tags.id', $tagId)
                            ->where('tags.section', 'game');
                    });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($games->isEmpty()) {
            $games = GameTranslation::with($relations)
                ->where('status', $published)
                ->whereHas('game', function ($query) use ($tagId, $published) {
                    $query->where('status', $published)
                        ->whereHas('tags', function ($q) use ($tagId) {
                            $q->where('tags.id', $tagId)
                                ->where('tags.section', 'game');
                        });
                })
                ->latest()
                ->paginate(12)
                ->withQueryString();
        }

        return view('games.tag', compact('tag_trans', 'games'));
    }
}
