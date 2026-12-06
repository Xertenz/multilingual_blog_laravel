<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $rateKey = 'search:' . ($request->user()?->id ?? $request->ip());
        if (RateLimiter::tooManyAttempts($rateKey, 45)) {
            $seconds = RateLimiter::availableIn($rateKey);
            abort(429, "Too many search requests. Try again in {$seconds} seconds.");
        }
        RateLimiter::hit($rateKey, 60);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = trim((string) ($validated['q'] ?? ''));
        $locale = LaravelLocalization::getCurrentLocale() ?: app()->getLocale();
        $published = ContentStatus::PUBLISHED->value;

        $articles = Article::query()
            ->where('status', $published)
            ->whereHas('translations', function ($q) use ($locale, $published) {
                $q->where('locale', $locale)->where('status', $published);
            })
            ->with([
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
                'author',
            ])
            ->when($query !== '', fn($q) => $q->search($query))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('search', compact('articles', 'query'));
    }
}
