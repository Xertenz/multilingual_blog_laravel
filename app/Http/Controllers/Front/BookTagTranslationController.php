<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\BookTranslation;
use App\Models\TagTranslation;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class BookTagTranslationController extends Controller
{
    public function show(int $id, ?string $slug = null)
    {
        $tag_trans = TagTranslation::with([
            'tag' => function ($query) {
                $query->where('section', 'book');
            },
            'tag.translations',
        ])->find($id);

        if (!$tag_trans || !$tag_trans->tag) {
            return to_route('books.index');
        }

        $currentLocale = LaravelLocalization::getCurrentLocale();

        if ($tag_trans->locale !== $currentLocale) {
            $targetTrans = $tag_trans->tag->translations
                ? $tag_trans->tag->translations->firstWhere('locale', $currentLocale)
                : null;

            if ($targetTrans) {
                return redirect()->route('book-tags.show', [
                    'id'   => $targetTrans->id,
                    'slug' => $targetTrans->slug,
                ]);
            }

            return to_route('books.index')
                ->with('info', __('This tag is not available in your language.'));
        }

        if (!empty($tag_trans->slug) && $slug !== $tag_trans->slug) {
            return redirect()->route('book-tags.show', [
                'id'   => $tag_trans->id,
                'slug' => $tag_trans->slug,
            ], 301);
        }

        $tagId = $tag_trans->tag_id ?? $tag_trans->tag->id;
        $published = ContentStatus::PUBLISHED->value;

        $relations = [
            'book.category' => function ($query) {
                $query->where('section', 'book')->where('is_active', true);
            },
            'book.category.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'book.tags' => function ($query) {
                $query->where('section', 'book');
            },
            'book.tags.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'book.media',
            'book.author',
            'media',
            'author',
        ];

        if (auth()->check()) {
            $relations[] = 'book.currentUserReadingProgress';
        }

        $translations = BookTranslation::where('locale', $currentLocale)
            ->where('status', $published)
            ->whereHas('book', function ($query) use ($tagId, $published) {
                $query->where('status', $published)
                    ->whereHas('tags', function ($q) use ($tagId) {
                        $q->where('tags.id', $tagId)
                            ->where('tags.section', 'book');
                    });
            })
            ->with($relations)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('books.tag', compact('tag_trans', 'translations'));
    }
}
