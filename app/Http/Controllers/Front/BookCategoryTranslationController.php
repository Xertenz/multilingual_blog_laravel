<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\BookTranslation;
use App\Models\CategoryTranslation;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class BookCategoryTranslationController extends Controller
{
    public function show(int $id, ?string $slug = null)
    {
        $category_trans = CategoryTranslation::with([
            'category' => function ($query) {
                $query->where('section', 'book')->where('is_active', true);
            },
            'category.translations',
        ])->find($id);

        if (!$category_trans || !$category_trans->category) {
            return to_route('books.index');
        }

        $currentLocale = LaravelLocalization::getCurrentLocale();

        if ($category_trans->locale !== $currentLocale) {
            $targetTrans = $category_trans->category->translations
                ? $category_trans->category->translations->firstWhere('locale', $currentLocale)
                : null;

            if ($targetTrans) {
                return redirect()->route('book-categories.show', [
                    'id'   => $targetTrans->id,
                    'slug' => $targetTrans->slug,
                ]);
            }

            return to_route('books.index')
                ->with('info', __('This category is not available in your language.'));
        }

        if (!empty($category_trans->slug) && $slug !== $category_trans->slug) {
            return redirect()->route('book-categories.show', [
                'id'   => $category_trans->id,
                'slug' => $category_trans->slug,
            ], 301);
        }

        $categoryId = $category_trans->category->id;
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
            ->whereHas('book', function ($query) use ($categoryId, $published) {
                $query->where('status', $published)
                    ->where('category_id', $categoryId);
            })
            ->with($relations)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('books.category', compact('category_trans', 'translations'));
    }
}
