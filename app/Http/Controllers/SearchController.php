<?php

namespace App\Http\Controllers;

use App\Data\SearchResultItem;
use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Book;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\MediaSummary;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SearchController extends Controller
{
    private const SECTIONS = ['articles', 'books', 'games', 'media', 'community', 'stories'];

    public function __invoke(Request $request)
    {
        $rawQuery = $request->input('q');
        $cleanQuery = is_string($rawQuery) ? $this->cleanSearchQuery($rawQuery) : '';

        $request->merge([
            'q'       => $cleanQuery !== '' ? $cleanQuery : null,
            'section' => is_string($request->input('section')) ? trim($request->input('section')) : 'all',
        ]);

        $validated = $request->validate([
            'q'       => ['nullable', 'string', 'max:100'],
            'section' => ['nullable', 'string', Rule::in(array_merge(['all'], self::SECTIONS))],
        ]);

        $query = (string) ($validated['q'] ?? '');
        $section = (string) ($validated['section'] ?? 'all');

        $locale = LaravelLocalization::getCurrentLocale() ?: app()->getLocale();
        $escaped = addcslashes(mb_substr($query, 0, 100), '%_\\');
        $like = "%{$escaped}%";

        $countsKey = 'search:counts:' . $locale . ':' . sha1($query);
        $counts = Cache::remember($countsKey, now()->addSeconds(60), function () use ($query, $like, $locale) {
            return [
                'articles'  => $this->articlesQuery($query, $locale)->count(),
                'books'     => $this->booksQuery($query, $like, $locale)->count(),
                'games'     => $this->gamesQuery($query, $like, $locale)->count(),
                'media'     => $this->mediaQuery($query, $like, $locale)->count(),
                'community' => $this->communityQuery($query, $like, $locale)->count(),
                'stories'   => $this->storiesQuery($query, $like, $locale)->count(),
            ];
        });

        $totalCount = array_sum($counts);

        if ($section === 'all') {
            $allKey = 'search:all:' . $locale . ':' . sha1($query);
            $items = Cache::remember($allKey, now()->addSeconds(60), function () use ($query, $like, $locale) {
                $perSection = 4;

                return collect()
                    ->merge($this->mapArticles($this->articlesQuery($query, $locale)->latest()->take($perSection)->get(), $locale))
                    ->merge($this->mapBooks($this->booksQuery($query, $like, $locale)->latest()->take($perSection)->get(), $locale))
                    ->merge($this->mapGames($this->gamesQuery($query, $like, $locale)->latest()->take($perSection)->get(), $locale))
                    ->merge($this->mapMedia($this->mediaQuery($query, $like, $locale)->latest()->take($perSection)->get(), $locale))
                    ->merge($this->mapCommunity($this->communityQuery($query, $like, $locale)->latest()->take($perSection)->get()))
                    ->merge($this->mapStories($this->storiesQuery($query, $like, $locale)->latest()->take($perSection)->get()));
            });

            $results = null;
        } else {
            $items = collect();
            $paginator = match ($section) {
                'articles'  => $this->articlesQuery($query, $locale)->latest()->paginate(12)->withQueryString(),
                'books'     => $this->booksQuery($query, $like, $locale)->latest()->paginate(12)->withQueryString(),
                'games'     => $this->gamesQuery($query, $like, $locale)->latest()->paginate(12)->withQueryString(),
                'media'     => $this->mediaQuery($query, $like, $locale)->latest()->paginate(12)->withQueryString(),
                'community' => $this->communityQuery($query, $like, $locale)->latest()->paginate(12)->withQueryString(),
                'stories'   => $this->storiesQuery($query, $like, $locale)->latest()->paginate(12)->withQueryString(),
            };

            $mapped = match ($section) {
                'articles'  => $this->mapArticles($paginator->getCollection(), $locale),
                'books'     => $this->mapBooks($paginator->getCollection(), $locale),
                'games'     => $this->mapGames($paginator->getCollection(), $locale),
                'media'     => $this->mapMedia($paginator->getCollection(), $locale),
                'community' => $this->mapCommunity($paginator->getCollection()),
                'stories'   => $this->mapStories($paginator->getCollection()),
            };

            $results = new LengthAwarePaginator(
                $mapped,
                $paginator->total(),
                $paginator->perPage(),
                $paginator->currentPage(),
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }

        return view('search', compact('query', 'section', 'counts', 'totalCount', 'items', 'results'));
    }

    private function cleanSearchQuery(string $value): string
    {
        $cleaned = strip_tags($value);
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $cleaned) ?? '';

        return mb_substr(trim($cleaned), 0, 100);
    }

    private function articlesQuery(string $query, string $locale)
    {
        $published = ContentStatus::PUBLISHED->value;

        return Article::query()
            ->where('status', $published)
            ->whereHas('translations', fn($q) => $q->where('locale', $locale)->where('status', $published))
            ->with([
                'translations' => fn($q) => $q->where('locale', $locale)->where('status', $published),
                'media',
                'category.translations' => fn($q) => $q->where('locale', $locale),
                'author',
            ])
            ->when($query !== '', fn($q) => $q->search($query, $locale));
    }

    private function booksQuery(string $query, string $like, string $locale)
    {
        $published = ContentStatus::PUBLISHED->value;

        return Book::query()
            ->where('status', $published)
            ->whereHas('translations', fn($q) => $q->where('locale', $locale)->where('status', $published))
            ->with([
                'translations' => fn($q) => $q->where('locale', $locale)->where('status', $published),
                'media',
                'author',
            ])
            ->when($query !== '', function ($q) use ($locale, $published, $like) {
                $q->whereHas('translations', function ($t) use ($locale, $published, $like) {
                    $t->where('locale', $locale)
                        ->where('status', $published)
                        ->where(fn($sub) => $sub->where('title', 'LIKE', $like)
                            ->orWhere('book_author', 'LIKE', $like)
                            ->orWhere('summary', 'LIKE', $like));
                });
            });
    }

    private function gamesQuery(string $query, string $like, string $locale)
    {
        $published = ContentStatus::PUBLISHED->value;

        return Game::query()
            ->where('status', $published)
            ->whereHas('translations', fn($q) => $q->where('locale', $locale)->where('status', $published))
            ->with([
                'translations' => fn($q) => $q->where('locale', $locale)->where('status', $published),
                'media',
                'author',
            ])
            ->when($query !== '', function ($q) use ($locale, $published, $like) {
                $q->whereHas('translations', function ($t) use ($locale, $published, $like) {
                    $t->where('locale', $locale)
                        ->where('status', $published)
                        ->where(fn($sub) => $sub->where('title', 'LIKE', $like)
                            ->orWhere('meta_description', 'LIKE', $like)
                            ->orWhere('content', 'LIKE', $like));
                });
            });
    }

    private function mediaQuery(string $query, string $like, string $locale)
    {
        $published = ContentStatus::PUBLISHED->value;

        return MediaSummary::query()
            ->where('status', $published)
            ->whereHas('translations', fn($q) => $q->where('locale', $locale)->where('status', $published))
            ->with([
                'translations' => fn($q) => $q->where('locale', $locale)->where('status', $published),
                'media',
                'author',
            ])
            ->when($query !== '', function ($q) use ($locale, $published, $like) {
                $q->whereHas('translations', function ($t) use ($locale, $published, $like) {
                    $t->where('locale', $locale)
                        ->where('status', $published)
                        ->where(fn($sub) => $sub->where('title', 'LIKE', $like)
                            ->orWhere('synopsis', 'LIKE', $like)
                            ->orWhere('review_analysis', 'LIKE', $like)
                            ->orWhere('meta_description', 'LIKE', $like));
                });
            });
    }

    private function communityQuery(string $query, string $like, string $locale)
    {
        return CommunityCase::query()
            ->where('moderation_status', 'approved')
            ->where('locale', $locale)
            ->with(['author'])
            ->when($query !== '', function ($q) use ($like) {
                $q->where(fn($sub) => $sub->where('title', 'LIKE', $like)->orWhere('body', 'LIKE', $like));
            });
    }

    private function storiesQuery(string $query, string $like, string $locale)
    {
        return Story::query()
            ->published()
            ->where('locale', $locale)
            ->with(['media', 'author'])
            ->when($query !== '', function ($q) use ($like) {
                $q->where(fn($sub) => $sub->where('title', 'LIKE', $like)->orWhere('synopsis', 'LIKE', $like));
            });
    }

    /** @return Collection<int, SearchResultItem> */
    private function mapArticles(Collection $rows, string $locale): Collection
    {
        return $rows->map(function (Article $article) use ($locale) {
            $t = $article->translations->firstWhere('locale', $locale) ?? $article->translations->first();
            if (!$t) return null;

            return new SearchResultItem(
                section: 'articles',
                sectionLabel: __('components/navbar.articles'),
                id: $article->id,
                title: $t->title,
                excerpt: Str::limit(strip_tags((string) ($t->description ?: $t->meta_description)), 120),
                url: route('articles.show', ['id' => $t->id, 'slug' => $t->slug]),
                image: $article->hasMedia('featured_imgs')
                    ? ($article->getFirstMediaUrl('featured_imgs', 'medium') ?: $article->getFirstMediaUrl('featured_imgs'))
                    : asset('images/default-article.jpg'),
                locale: $locale,
                authorName: $t->author?->name ?? $article->author?->name,
                date: $t->created_at,
            );
        })->filter()->values();
    }

    private function mapBooks(Collection $rows, string $locale): Collection
    {
        return $rows->map(function (Book $book) use ($locale) {
            $t = $book->translations->firstWhere('locale', $locale) ?? $book->translations->first();
            if (!$t) return null;

            return new SearchResultItem(
                section: 'books',
                sectionLabel: __('components/navbar.books'),
                id: $book->id,
                title: $t->title,
                excerpt: Str::limit(strip_tags((string) $t->summary), 120),
                url: route('books.show', ['id' => $t->id, 'slug' => $t->slug]),
                image: $book->hasMedia('cover_imgs')
                    ? ($book->getFirstMediaUrl('cover_imgs', 'medium') ?: $book->getFirstMediaUrl('cover_imgs'))
                    : asset('images/default-article.jpg'),
                locale: $locale,
                authorName: $t->author?->name ?? $t->book_author ?? $book->author?->name,
                date: $t->created_at,
            );
        })->filter()->values();
    }

    private function mapGames(Collection $rows, string $locale): Collection
    {
        return $rows->map(function (Game $game) use ($locale) {
            $t = $game->translations->firstWhere('locale', $locale) ?? $game->translations->first();
            if (!$t) return null;

            return new SearchResultItem(
                section: 'games',
                sectionLabel: __('components/navbar.games'),
                id: $game->id,
                title: $t->title,
                excerpt: Str::limit(strip_tags((string) ($t->meta_description ?: $t->content)), 120),
                url: route('games.show', ['id' => $t->id, 'slug' => $t->slug]),
                image: $game->hasMedia('cover_imgs')
                    ? ($game->getFirstMediaUrl('cover_imgs', 'medium') ?: $game->getFirstMediaUrl('cover_imgs'))
                    : asset('images/default-article.jpg'),
                locale: $locale,
                authorName: $t->author?->name ?? $game->author?->name,
                date: $t->created_at,
            );
        })->filter()->values();
    }

    private function mapMedia(Collection $rows, string $locale): Collection
    {
        return $rows->map(function (MediaSummary $item) use ($locale) {
            $t = $item->translations->firstWhere('locale', $locale) ?? $item->translations->first();
            if (!$t) return null;

            return new SearchResultItem(
                section: 'media',
                sectionLabel: __('components/navbar.media_summaries'),
                id: $item->id,
                title: $t->title,
                excerpt: Str::limit(strip_tags((string) ($t->synopsis ?: $t->meta_description ?: $t->review_analysis)), 120),
                url: route('media-summaries.show', ['id' => $item->id, 'slug' => $t->slug]),
                image: $item->hasMedia('featured_imgs')
                    ? ($item->getFirstMediaUrl('featured_imgs', 'medium') ?: $item->getFirstMediaUrl('featured_imgs'))
                    : asset('images/default-article.jpg'),
                locale: $locale,
                authorName: $t->author?->name ?? $item->author?->name,
                date: $t->created_at,
            );
        })->filter()->values();
    }

    private function mapCommunity(Collection $rows): Collection
    {
        return $rows->map(fn(CommunityCase $case) => new SearchResultItem(
            section: 'community',
            sectionLabel: __('components/navbar.community'),
            id: $case->id,
            title: $case->title,
            excerpt: Str::limit(strip_tags((string) $case->body), 120),
            url: route('community.cases.show', ['id' => $case->id, 'slug' => $case->slug]),
            image: asset('images/default-article.jpg'),
            locale: $case->locale,
            authorName: $case->author?->name,
            date: $case->created_at,
        ));
    }

    private function mapStories(Collection $rows): Collection
    {
        return $rows->map(fn(Story $story) => new SearchResultItem(
            section: 'stories',
            sectionLabel: __('components/navbar.stories'),
            id: $story->id,
            title: $story->title,
            excerpt: Str::limit(strip_tags((string) $story->synopsis), 120),
            url: route('stories.show', ['id' => $story->id, 'slug' => $story->slug]),
            image: $story->hasMedia('cover_imgs')
                ? ($story->getFirstMediaUrl('cover_imgs', 'medium') ?: $story->getFirstMediaUrl('cover_imgs'))
                : asset('images/default-article.jpg'),
            locale: $story->locale,
            authorName: $story->author?->name,
            date: $story->published_at ?? $story->created_at,
        ));
    }
}
