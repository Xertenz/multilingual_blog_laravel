<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\CategoryTranslation;
use App\Models\GameTranslation;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class GameCategoryTranslationController extends Controller
{
    public function show(int $id, ?string $slug = null)
    {
        $category_trans = CategoryTranslation::with([
            'category' => function ($query) {
                $query->where('section', 'game')->where('is_active', true);
            },
            'category.translations',
        ])->find($id);

        if (!$category_trans || !$category_trans->category) {
            return to_route('games.index');
        }

        $currentLocale = LaravelLocalization::getCurrentLocale();

        if ($category_trans->locale !== $currentLocale) {
            $targetTrans = $category_trans->category->translations
                ? $category_trans->category->translations->firstWhere('locale', $currentLocale)
                : null;

            if ($targetTrans) {
                return redirect()->route('game-categories.show', [
                    'id'   => $targetTrans->id,
                    'slug' => $targetTrans->slug,
                ]);
            }

            return to_route('games.index')
                ->with('info', __('This category is not available in your language.'));
        }

        if (!empty($category_trans->slug) && $slug !== $category_trans->slug) {
            return redirect()->route('game-categories.show', [
                'id'   => $category_trans->id,
                'slug' => $category_trans->slug,
            ], 301);
        }

        $categoryId = $category_trans->category->id;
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
            ->whereHas('game', function ($query) use ($categoryId, $published) {
                $query->where('status', $published)
                    ->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($games->isEmpty()) {
            $games = GameTranslation::with($relations)
                ->where('status', $published)
                ->whereHas('game', function ($query) use ($categoryId, $published) {
                    $query->where('status', $published)
                        ->where('category_id', $categoryId);
                })
                ->latest()
                ->paginate(12)
                ->withQueryString();
        }

        return view('games.category', compact('category_trans', 'games'));
    }
}
