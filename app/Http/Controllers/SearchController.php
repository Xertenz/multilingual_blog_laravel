<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Article;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = trim((string) $request->input('q'));
        $locale = app()->getLocale();
        $published = ContentStatus::PUBLISHED->value;

        $articles = Article::with([
            'translations' => function ($q) use ($locale, $published) {
                $q->where('locale', $locale)->where('status', $published);
            },
            'media',
            'category' => function ($q) {
                $q->where('section', 'article')->where('is_active', true);
            },
            'category.translations' => function ($q) use ($locale) {
                $q->where('locale', $locale);
            },
        ])
            ->where('status', $published)
            ->when($query !== '', fn($q) => $q->search($query))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('search', compact('articles', 'query'));
    }
}
