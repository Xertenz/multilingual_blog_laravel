<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\GameTranslation;
use DOMDocument;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class GameController extends Controller
{
    public function index()
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();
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
            ->whereHas('game', function ($query) use ($published) {
                $query->where('status', $published);
            })
            ->latest()
            ->paginate(12);

        /*
        if ($games->isEmpty()) {
            $games = GameTranslation::with($relations)
                ->where('status', $published)
                ->whereHas('game', function ($query) use ($published) {
                    $query->where('status', $published);
                })
                ->latest()
                ->paginate(12);
        }
        */

        return view('games.index', compact('games'));
    }

    public function show(int $id, ?string $slug = null)
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();

        $game_trans = GameTranslation::with([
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
        ])->find($id);

        if (!$game_trans || !$game_trans->game) {
            return to_route('home.index')->with('error', __('Game review not found.'));
        }

        if (
            $game_trans->game->status !== ContentStatus::PUBLISHED
            || $game_trans->status !== ContentStatus::PUBLISHED
        ) {
            return to_route('home.index')->with('info', __('This game review is not published yet.'));
        }

        if ($game_trans->locale !== $currentLocale) {
            $localizedTrans = $game_trans->game->translations
                ->where('locale', $currentLocale)
                ->where('status', ContentStatus::PUBLISHED)
                ->first();

            if ($localizedTrans) {
                return redirect()->route('games.show', [
                    'id'   => $localizedTrans->id,
                    'slug' => $localizedTrans->slug ?? 'game',
                ]);
            }

            return to_route('home.index')->with('info', __('This game review is not available in your language.'));
        }

        if (!empty($game_trans->slug) && $slug !== $game_trans->slug) {
            return redirect()->route('games.show', [
                'id'   => $game_trans->id,
                'slug' => $game_trans->slug,
            ], 301);
        }

        $game_trans->increment('views');
        $game_trans->game->increment('views');

        if (!empty($game_trans->content)) {
            $doc = new DOMDocument();
            @$doc->loadHTML(
                mb_convert_encoding($game_trans->content, 'HTML-ENTITIES', 'UTF-8'),
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );

            $imgs = $doc->getElementsByTagName('img');
            $imgIds = [];

            foreach ($imgs as $img) {
                $contentImgId = $img->getAttribute('data-image-id');
                if ($contentImgId) {
                    $imgIds[] = (int) $contentImgId;
                }
            }

            if (!empty($imgIds)) {
                $mediaMap = Media::whereIn('id', array_unique($imgIds))->get()->keyBy('id');

                foreach ($imgs as $img) {
                    $contentImgId = (int) $img->getAttribute('data-image-id');
                    $media = $mediaMap->get($contentImgId);
                    if ($media) {
                        $img->setAttribute('srcset', $media->getSrcset());
                        $img->setAttribute('sizes', '(max-width: 768px) 100vw, 1200px');
                    }
                }
            }

            $game_trans->content = $doc->saveHTML();
        }

        return view('games.show', compact('game_trans'));
    }
}
