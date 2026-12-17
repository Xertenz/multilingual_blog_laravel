<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\BookTranslation;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class BookController extends Controller
{
    /**
     * عرض قائمة الكتب وملخصاتها المنشورة للزوار
     */
    public function index()
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();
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
            'media',
        ];

        if (auth()->check()) {
            $relations[] = 'book.currentUserReadingProgress';
        }

        $translations = BookTranslation::where('locale', $currentLocale)
            ->where('status', $published)
            ->whereHas('book', function ($query) use ($published) {
                $query->where('status', $published);
            })
            ->with($relations)
            ->latest()
            ->paginate(10);

        return view('books.index', compact('translations'));
    }

    /**
     * عرض تفاصيل كتاب منشور مع ملخصه ورابط الشراء
     */
    public function show(int $id, ?string $slug = null)
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();
        $published = ContentStatus::PUBLISHED->value;

        $trans = BookTranslation::with([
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
            'book.translations' => function ($query) use ($published) {
                $query->where('status', $published);
            },
        ])->findOrFail($id);

        $book = $trans->book;

        if (
            !$book
            || $book->status !== ContentStatus::PUBLISHED
            || $trans->status !== ContentStatus::PUBLISHED
        ) {
            return redirect()->route('books.index')
                ->with('info', __('This book is not available at the moment.'));
        }

        if ($trans->locale !== $currentLocale) {
            $localizedTrans = $book->translations
                ->firstWhere('locale', $currentLocale);

            if ($localizedTrans) {
                return redirect()->route('books.show', [
                    'id'   => $localizedTrans->id,
                    'slug' => $localizedTrans->slug ?? 'book',
                ]);
            }

            return redirect()->route('books.index')
                ->with('info', __('This book is not available in your language.'));
        }

        $translation = $trans;

        if (!empty($translation->slug) && $slug !== $translation->slug) {
            return redirect()->route('books.show', [
                'id'   => $translation->id,
                'slug' => $translation->slug,
            ], 301);
        }

        $translation->increment('views');
        $book->increment('views');

        return view('books.show', compact('book', 'translation'));
    }
}
