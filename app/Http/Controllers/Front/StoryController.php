<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ReadingProgress;
use App\Models\Story;
use App\Models\StoryChapter;
use App\Models\Tag;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $locale = $request->query('locale');
        $categoryId = $request->query('category');
        $tagId = $request->query('tag');
        $completed = $request->query('completed');

        $supportedLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $stories = Story::query()
            ->published()
            ->with([
                'author:id,name',
                'category.currentTranslation',
                'category.translations',
                'tags.currentTranslation',
                'tags.translations',
                'media',
            ])
            ->withCount([
                'publishedChapters as published_chapters_count',
            ])
            ->when(
                in_array($type, ['short_story', 'novel'], true),
                fn($q) => $q->where('type', $type)
            )
            ->when(
                is_string($locale) && in_array($locale, $supportedLocales, true),
                fn($q) => $q->where('locale', $locale)
            )
            ->when(
                is_numeric($categoryId),
                fn($q) => $q->where('category_id', (int) $categoryId)
            )
            ->when(
                is_numeric($tagId),
                fn($q) => $q->whereHas('tags', fn($tq) => $tq->where('tags.id', (int) $tagId))
            )
            ->when(
                $completed === '1',
                fn($q) => $q->where('is_completed', true)
            )
            ->latest('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $storyProgressMap = collect();
        $userId = auth()->id();

        if ($userId && $stories->isNotEmpty()) {
            $storyIds = $stories->pluck('id')->all();

            // 1. التقدم المباشر للقصص القصيرة (بدون فصول)
            $directStoryProgress = ReadingProgress::query()
                ->where('user_id', $userId)
                ->whereIn('readable_type', ['story', Story::class])
                ->whereIn('readable_id', $storyIds)
                ->pluck('progress_percent', 'readable_id');

            foreach ($directStoryProgress as $storyId => $percent) {
                $storyProgressMap[(int) $storyId] = (int) $percent;
            }

            // 2. متوسط تقدم الفصول المنشورة للقصص التي تملك فصولاً
            $chaptersByStory = StoryChapter::query()
                ->published()
                ->whereIn('story_id', $storyIds)
                ->get(['id', 'story_id'])
                ->groupBy('story_id');

            $chapterIds = $chaptersByStory->flatten(1)->pluck('id')->all();

            if (!empty($chapterIds)) {
                $progressByChapterId = ReadingProgress::query()
                    ->where('user_id', $userId)
                    ->whereIn('readable_type', ['story_chapter', StoryChapter::class])
                    ->whereIn('readable_id', $chapterIds)
                    ->pluck('progress_percent', 'readable_id');

                foreach ($chaptersByStory as $storyId => $chapters) {
                    $totalChapters = $chapters->count();
                    if ($totalChapters > 0) {
                        $sum = $chapters->sum(fn($ch) => (int) ($progressByChapterId[$ch->id] ?? 0));
                        $storyProgressMap[(int) $storyId] = (int) round($sum / $totalChapters);
                    }
                }
            }
        }

        $categories = Category::forSection('story')
            ->active()
            ->ordered()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $tags = Tag::forSection('story')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $locales = LaravelLocalization::getSupportedLocales();

        return view('stories.index', compact(
            'stories',
            'storyProgressMap',
            'categories',
            'tags',
            'locales',
            'type',
            'locale',
            'categoryId',
            'tagId',
            'completed'
        ));
    }

    public function show(Request $request, int $id, ?string $slug = null)
    {
        $story = Story::query()
            ->published()
            ->with([
                'author:id,name',
                'category.currentTranslation',
                'category.translations',
                'tags.currentTranslation',
                'tags.translations',
                'publishedChapters',
                'media',
            ])
            ->findOrFail($id);

        if ($slug !== $story->slug) {
            return redirect()->route('stories.show', [
                'id'   => $story->id,
                'slug' => $story->slug,
            ], 301);
        }

        $this->incrementViewsOncePerSession($request, 'story_viewed_' . $story->id, fn() => $story->increment('views'));

        $firstChapter = $story->publishedChapters->first();

        return view('stories.show', compact('story', 'firstChapter'));
    }

    public function readChapter(Request $request, int $id, string $slug, int $chapterNumber)
    {
        $story = Story::query()
            ->published()
            ->with([
                'author:id,name',
                'category.currentTranslation',
                'category.translations',
                'publishedChapters',
            ])
            ->findOrFail($id);

        if ($slug !== $story->slug) {
            return redirect()->route('stories.chapters.show', [
                'id'            => $story->id,
                'slug'          => $story->slug,
                'chapterNumber' => $chapterNumber,
            ], 301);
        }

        /** @var StoryChapter|null $chapter */
        $chapter = $story->publishedChapters
            ->firstWhere('chapter_number', $chapterNumber);

        abort_if(!$chapter, 404);

        $chapters = $story->publishedChapters->values();
        $currentIndex = $chapters->search(fn($item) => (int) $item->id === (int) $chapter->id);

        $previousChapter = ($currentIndex !== false && $currentIndex > 0)
            ? $chapters->get($currentIndex - 1)
            : null;

        $nextChapter = ($currentIndex !== false && $currentIndex < $chapters->count() - 1)
            ? $chapters->get($currentIndex + 1)
            : null;

        $this->incrementViewsOncePerSession(
            $request,
            'story_chapter_viewed_' . $chapter->id,
            fn() => $chapter->increment('views')
        );

        return view('stories.chapter', compact(
            'story',
            'chapter',
            'chapters',
            'previousChapter',
            'nextChapter'
        ));
    }

    private function incrementViewsOncePerSession(Request $request, string $sessionKey, callable $callback): void
    {
        if (!$request->session()->has($sessionKey)) {
            $callback();
            $request->session()->put($sessionKey, true);
        }
    }

    /*
    public function category(Request $request, int $id, ?string $slug = null)
    {
        $category = Category::forSection('story')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->findOrFail($id);

        $translation = $category->currentTranslation
            ?? $category->translations->firstWhere('locale', app()->getLocale())
            ?? $category->translations->first();

        $expectedSlug = $translation?->slug;

        if ($expectedSlug && $slug !== $expectedSlug) {
            return redirect()->route('stories.categories.show', [
                'id'   => $category->id,
                'slug' => $expectedSlug,
            ], 301);
        }

        $request->merge(['category' => $category->id]);

        return $this->index($request)->with('activeCategory', $category);
    }

    public function tag(Request $request, int $id, ?string $slug = null)
    {
        $tag = Tag::forSection('story')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->findOrFail($id);

        $translation = $tag->currentTranslation
            ?? $tag->translations->firstWhere('locale', app()->getLocale())
            ?? $tag->translations->first();

        $expectedSlug = $translation?->slug;

        if ($expectedSlug && $slug !== $expectedSlug) {
            return redirect()->route('stories.tags.show', [
                'id'   => $tag->id,
                'slug' => $expectedSlug,
            ], 301);
        }

        $request->merge(['tag' => $tag->id]);

        return $this->index($request)->with('activeTag', $tag);
    }
    */

    public function category(Request $request, int $id, ?string $slug = null)
    {
        $category = Category::forSection('story')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->findOrFail($id);

        $translation = $category->currentTranslation
            ?? $category->translations->firstWhere('locale', app()->getLocale())
            ?? $category->translations->first();

        $expectedSlug = $translation?->slug;

        if ($expectedSlug && $slug !== $expectedSlug) {
            return redirect()->route('stories.categories.show', [
                'id'   => $category->id,
                'slug' => $expectedSlug,
            ], 301);
        }

        $listing = $this->buildStoriesListing(
            request: $request,
            categoryId: $category->id,
            tagId: null
        );

        return view('stories.category', array_merge($listing, [
            'category'    => $category,
            'translation' => $translation,
        ]));
    }

    public function tag(Request $request, int $id, ?string $slug = null)
    {
        $tag = Tag::forSection('story')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->findOrFail($id);

        $translation = $tag->currentTranslation
            ?? $tag->translations->firstWhere('locale', app()->getLocale())
            ?? $tag->translations->first();

        $expectedSlug = $translation?->slug;

        if ($expectedSlug && $slug !== $expectedSlug) {
            return redirect()->route('stories.tags.show', [
                'id'   => $tag->id,
                'slug' => $expectedSlug,
            ], 301);
        }

        $listing = $this->buildStoriesListing(
            request: $request,
            categoryId: null,
            tagId: $tag->id
        );

        return view('stories.tag', array_merge($listing, [
            'tag'         => $tag,
            'translation' => $translation,
        ]));
    }

    private function buildStoriesListing(Request $request, ?int $categoryId = null, ?int $tagId = null): array
    {
        $type = $request->query('type');
        $locale = $request->query('locale');
        $completed = $request->query('completed');

        $supportedLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $stories = Story::query()
            ->published()
            ->with([
                'author:id,name',
                'category.currentTranslation',
                'category.translations',
                'tags.currentTranslation',
                'tags.translations',
                'media',
            ])
            ->withCount([
                'publishedChapters as published_chapters_count',
            ])
            ->when(
                in_array($type, ['short_story', 'novel'], true),
                fn($q) => $q->where('type', $type)
            )
            ->when(
                is_string($locale) && in_array($locale, $supportedLocales, true),
                fn($q) => $q->where('locale', $locale)
            )
            ->when(
                !is_null($categoryId),
                fn($q) => $q->where('category_id', $categoryId)
            )
            ->when(
                !is_null($tagId),
                fn($q) => $q->whereHas('tags', fn($tq) => $tq->where('tags.id', $tagId))
            )
            ->when(
                $completed === '1',
                fn($q) => $q->where('is_completed', true)
            )
            ->latest('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $storyProgressMap = collect();
        $userId = auth()->id();

        if ($userId && $stories->isNotEmpty()) {
            $storyIds = $stories->pluck('id')->all();

            $directStoryProgress = ReadingProgress::query()
                ->where('user_id', $userId)
                ->whereIn('readable_type', ['story', Story::class])
                ->whereIn('readable_id', $storyIds)
                ->pluck('progress_percent', 'readable_id');

            foreach ($directStoryProgress as $storyId => $percent) {
                $storyProgressMap[(int) $storyId] = (int) $percent;
            }

            $chaptersByStory = StoryChapter::query()
                ->published()
                ->whereIn('story_id', $storyIds)
                ->get(['id', 'story_id'])
                ->groupBy('story_id');

            $chapterIds = $chaptersByStory->flatten(1)->pluck('id')->all();

            if (!empty($chapterIds)) {
                $progressByChapterId = ReadingProgress::query()
                    ->where('user_id', $userId)
                    ->whereIn('readable_type', ['story_chapter', StoryChapter::class])
                    ->whereIn('readable_id', $chapterIds)
                    ->pluck('progress_percent', 'readable_id');

                foreach ($chaptersByStory as $storyId => $chapters) {
                    $totalChapters = $chapters->count();
                    if ($totalChapters > 0) {
                        $sum = $chapters->sum(fn($ch) => (int) ($progressByChapterId[$ch->id] ?? 0));
                        $storyProgressMap[(int) $storyId] = (int) round($sum / $totalChapters);
                    }
                }
            }
        }

        $locales = LaravelLocalization::getSupportedLocales();

        return compact(
            'stories',
            'storyProgressMap',
            'locales',
            'type',
            'locale',
            'completed'
        );
    }
}
