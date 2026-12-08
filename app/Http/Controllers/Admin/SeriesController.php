<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Book;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\MediaSummary;
use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SeriesController extends Controller
{
    public function index()
    {
        $series = Series::with(['translations', 'author'])
            ->withCount(['articles', 'communityCases', 'books', 'games', 'mediaSummaries'])
            ->latest()
            ->paginate(15);

        $supportedLocales = LaravelLocalization::getSupportedLocales();

        return view('admin.series.index', compact('series', 'supportedLocales'));
    }

    public function create()
    {
        $locales = LaravelLocalization::getSupportedLocales();

        $articles = Article::with('translations')->latest()->get();
        $communityCases = CommunityCase::latest()->get();
        $books = Book::with('translations')->latest()->get();
        $games = Game::with('translations')->latest()->get();
        $mediaSummaries = MediaSummary::with('translations')->latest()->get();

        return view('admin.series.create', compact('locales', 'articles', 'communityCases', 'books', 'games', 'mediaSummaries'));
    }

    public function store(Request $request)
    {
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $request->validate([
            'label' => 'required|string|max:255|unique:series,label',
            'status' => ['required', new Enum(ContentStatus::class)],

            'translations' => 'required|array',
            'translations.*.title' => 'nullable|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.slug' => 'nullable|string|max:255',
            'translations.*.status' => ['nullable', new Enum(ContentStatus::class)],

            'articles' => 'nullable|array',
            'articles.*' => 'exists:articles,id',
            'community_cases' => 'nullable|array',
            'community_cases.*' => 'exists:community_cases,id',
            'books' => 'nullable|array',
            'books.*' => 'exists:books,id',
            'games' => 'nullable|array',
            'games.*' => 'exists:games,id',
            'media_summaries' => 'nullable|array',
            'media_summaries.*' => 'exists:media_summaries,id',
        ]);

        // التحقق من عدم تكرار الـ slug لكل لغة عند الإنشاء
        foreach ($request->input('translations', []) as $localeCode => $transData) {
            if (!empty(trim($transData['slug'] ?? ''))) {
                $normalizedSlug = (string) Str::of(trim($transData['slug']))->slug('-');
                $request->merge([
                    'translations' => array_replace_recursive($request->input('translations', []), [
                        $localeCode => ['slug' => $normalizedSlug],
                    ]),
                ]);

                $request->validate([
                    "translations.{$localeCode}.slug" => [
                        'nullable',
                        'string',
                        'max:255',
                        Rule::unique('series_translations', 'slug')
                            ->where('locale', $localeCode),
                    ],
                ]);
            }
        }

        // التأكد من إدخال عنوان واحد على الأقل
        $hasAtLeastOneTitle = collect($request->input('translations', []))
            ->filter(fn($data, $locale) => in_array($locale, $validLocales) && !empty(trim($data['title'] ?? '')))
            ->isNotEmpty();

        if (!$hasAtLeastOneTitle) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['translations' => __('Please provide at least one translation title.')]);
        }

        DB::transaction(function () use ($request, $validLocales) {
            $series = Series::create([
                'user_id' => Auth::id(),
                'label' => trim($request->label),
                'status' => $request->status,
            ]);

            foreach ($request->input('translations', []) as $locale => $data) {
                if (!in_array($locale, $validLocales) || empty(trim($data['title'] ?? ''))) {
                    continue;
                }

                $slugSource = !empty(trim($data['slug'] ?? '')) ? $data['slug'] : $data['title'];
                $slug = (string) Str::of($slugSource)->slug('-');

                $translationStatus = $data['status'] ?? ContentStatus::DRAFT->value;

                $series->translations()->create([
                    'locale' => $locale,
                    'title' => trim($data['title']),
                    'description' => $data['description'] ?? null,
                    'slug' => trim($slug),
                    'status' => $translationStatus,
                ]);
            }

            $this->syncSeriesItems($series, $request);
        });

        return redirect()->route('admin.series.index')->with('success', 'Series Created Successfully.');
    }

    public function edit(Series $series)
    {
        $series->load(['translations', 'articles', 'communityCases', 'books', 'games', 'mediaSummaries']);
        $locales = LaravelLocalization::getSupportedLocales();

        $articles = Article::with('translations')->latest()->get();
        $communityCases = CommunityCase::latest()->get();
        $books = Book::with('translations')->latest()->get();
        $games = Game::with('translations')->latest()->get();
        $mediaSummaries = MediaSummary::with('translations')->latest()->get();

        return view('admin.series.edit', compact('series', 'locales', 'articles', 'communityCases', 'books', 'games', 'mediaSummaries'));
    }

    public function update(Request $request, Series $series)
    {
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $request->validate([
            'label' => ['required', 'string', 'max:255', Rule::unique('series', 'label')->ignore($series->id)],
            'status' => ['required', new Enum(ContentStatus::class)],

            'translations' => 'required|array',
            'translations.*.title' => 'nullable|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.status' => ['nullable', new Enum(ContentStatus::class)],

            'articles' => 'nullable|array',
            'articles.*' => 'exists:articles,id',
            'community_cases' => 'nullable|array',
            'community_cases.*' => 'exists:community_cases,id',
            'books' => 'nullable|array',
            'books.*' => 'exists:books,id',
            'games' => 'nullable|array',
            'games.*' => 'exists:games,id',
            'media_summaries' => 'nullable|array',
            'media_summaries.*' => 'exists:media_summaries,id',
        ]);

        // التحقق من عدم تكرار الـ slug لكل لغة عند التعديل
        foreach ($request->input('translations', []) as $localeCode => $transData) {
            if (!empty(trim($transData['slug'] ?? ''))) {
                $currentTransId = $series->translations()->where('locale', $localeCode)->value('id');
                $request->validate([
                    "translations.{$localeCode}.slug" => [
                        'nullable',
                        'string',
                        'max:255',
                        Rule::unique('series_translations', 'slug')
                            ->where('locale', $localeCode)
                            ->ignore($currentTransId),
                    ],
                ]);
            }
        }

        $hasAtLeastOneTitle = collect($request->input('translations', []))
            ->filter(fn($data, $locale) => in_array($locale, $validLocales) && !empty(trim($data['title'] ?? '')))
            ->isNotEmpty();

        if (!$hasAtLeastOneTitle) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['translations' => __('Please provide at least one translation title.')]);
        }

        DB::transaction(function () use ($request, $series, $validLocales) {
            $series->update([
                'label' => trim($request->label),
                'status' => $request->status,
            ]);

            foreach ($request->input('translations', []) as $locale => $data) {
                if (!in_array($locale, $validLocales)) {
                    continue;
                }

                // حذف الترجمة إذا تم إفراغ العنوان
                if (empty(trim($data['title'] ?? ''))) {
                    $series->translations()->where('locale', $locale)->delete();
                    continue;
                }

                $slugSource = !empty(trim($data['slug'] ?? '')) ? $data['slug'] : $data['title'];
                $slug = (string) Str::of($slugSource)->slug('-');

                $translationStatus = $data['status'] ?? ContentStatus::DRAFT->value;

                $series->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => trim($data['title']),
                        'description' => $data['description'] ?? null,
                        'slug' => trim($slug),
                        'status' => $translationStatus,
                    ]
                );
            }

            $this->syncSeriesItems($series, $request);
        });

        return redirect()->route('admin.series.index')->with('success', 'Series Updated Successfully.');
    }

    public function destroy(Series $series)
    {
        $series->delete();

        return redirect()->route('admin.series.index')->with('success', 'Series Deleted Successfully.');
    }

    private function syncSeriesItems(Series $series, Request $request): void
    {
        $order = 1;

        $articleSync = [];
        foreach ($request->input('articles', []) as $articleId) {
            $articleSync[$articleId] = ['sort_order' => $order++];
        }
        $series->articles()->sync($articleSync);

        $caseSync = [];
        foreach ($request->input('community_cases', []) as $caseId) {
            $caseSync[$caseId] = ['sort_order' => $order++];
        }
        $series->communityCases()->sync($caseSync);

        $bookSync = [];
        foreach ($request->input('books', []) as $bookId) {
            $bookSync[$bookId] = ['sort_order' => $order++];
        }
        $series->books()->sync($bookSync);

        $gameSync = [];
        foreach ($request->input('games', []) as $gameId) {
            $gameSync[$gameId] = ['sort_order' => $order++];
        }
        $series->games()->sync($gameSync);

        $mediaSync = [];
        foreach ($request->input('media_summaries', []) as $mediaId) {
            $mediaSync[$mediaId] = ['sort_order' => $order++];
        }
        $series->mediaSummaries()->sync($mediaSync);
    }
}
