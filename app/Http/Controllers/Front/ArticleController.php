<?php

namespace App\Http\Controllers\Front;

use App\Enums\CaseStatus;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleTranslation;
use DOMDocument;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();
        $publishedStatus = ContentStatus::PUBLISHED->value;

        $categoryId = $request->query('category');
        $tagId = $request->query('tag');
        $selectedCaseStatus = CaseStatus::tryFrom((string) $request->query('case_status'));

        $relations = [
            'translations' => function ($query) use ($currentLocale, $publishedStatus) {
                $query->where('locale', $currentLocale)
                    ->where('status', $publishedStatus);
            },
            'category' => function ($query) {
                $query->where('section', 'article')->where('is_active', true);
            },
            'category.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'media',
            'author',
        ];

        if (auth()->check()) {
            $relations[] = 'currentUserReadingProgress';
        }

        $articles = Article::query()
            ->with($relations)
            ->where('status', $publishedStatus)
            ->whereHas('translations', function ($query) use ($currentLocale, $publishedStatus) {
                $query->where('locale', $currentLocale)
                    ->where('status', $publishedStatus);
            })
            ->when(is_numeric($categoryId), function ($query) use ($categoryId) {
                $query->where('category_id', (int) $categoryId);
            })
            ->when(is_numeric($tagId), function ($query) use ($tagId) {
                $query->whereHas('tags', function ($q) use ($tagId) {
                    $q->where('tags.id', (int) $tagId)
                        ->where('tags.section', 'article');
                });
            })
            ->when($selectedCaseStatus, function ($query) use ($selectedCaseStatus) {
                $query->where('case_status', $selectedCaseStatus->value);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('articles.index', compact(
            'articles',
            'selectedCaseStatus'
        ));
    }

    public function show(int $article_trans_id, ?string $article_trans_slug = null)
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();

        $trans = ArticleTranslation::with([
            'article.comments' => function ($query) {
                $query->whereNull('parent_id')->with('replies');
            },
            'article.reactions' => function ($query) {
                $query->whereIn('type', ['like', 'dislike']);
            },
            'article.tags.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'article.category.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'article',
            'article.translations',
            'article.category',
            'article.tags',
            'article.media',
            'article.timelines.translations',
            'article.locations.translations',
        ])->find($article_trans_id);

        if (
            !$trans
            || $trans->article?->status !== ContentStatus::PUBLISHED
            || $trans->status !== ContentStatus::PUBLISHED
        ) {
            return to_route('home.index')->with('info', __('This article is not available at the moment.'));
        }

        $trans->increment('views');
        $trans->article->increment('views');

        $doc = new DOMDocument();
        @$doc->loadHTML(
            mb_convert_encoding($trans->description, 'HTML-ENTITIES', 'UTF-8'),
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        $contentImgIds = [];
        $imgs = $doc->getElementsByTagName('img');
        foreach ($imgs as $img) {
            $id = (int) $img->getAttribute('data-image-id');
            if ($id > 0) {
                $contentImgIds[] = $id;
            }
        }

        $mediaMap = !empty($contentImgIds)
            ? Media::whereIn('id', array_unique($contentImgIds))->get()->keyBy('id')
            : collect();

        foreach ($imgs as $img) {
            $content_img_id = $img->getAttribute('data-image-id');
            //$media = Media::find($content_img_id);
            $media = $mediaMap->get($content_img_id);
            if ($media) {
                $img->setAttribute('srcset', $media->getSrcset());
                $img->setAttribute('sizes', '(max-width: 768px) 100vw, 1200px');
            }
        }

        $trans->description = $doc->saveHTML();

        if ($trans->locale !== $currentLocale) {
            $target_translation = $trans->article->translations
                ->where('locale', $currentLocale)
                ->where('status', ContentStatus::PUBLISHED)
                ->first();

            if ($target_translation) {
                return redirect()->route('articles.show', [
                    'id'   => $target_translation->id,
                    'slug' => $target_translation->slug,
                ]);
            }

            return to_route('home.index')->with('info', __('This article is not available in your language.'));
        }

        if (empty($article_trans_slug) || $trans->slug !== $article_trans_slug) {
            return redirect()->route('articles.show', [
                'id'   => $trans->id,
                'slug' => $trans->slug,
            ], 301);
        }

        $categoryId = $trans->article->category_id;

        $relatedArticles = ArticleTranslation::with([
            'article.media',
            'article.category.translations',
            'author',
        ])
            ->where('locale', $currentLocale)
            ->where('status', ContentStatus::PUBLISHED->value)
            ->where('article_id', '!=', $trans->article_id)
            ->whereHas('article', function ($query) use ($categoryId) {
                $query->where('status', ContentStatus::PUBLISHED->value)
                    ->where('category_id', $categoryId);
            })
            ->latest()
            ->take(4)
            ->get();

        $previousArticle = ArticleTranslation::with('article')
            ->where('locale', $currentLocale)
            ->where('status', ContentStatus::PUBLISHED->value)
            ->where('id', '<', $trans->id)
            ->whereHas('article', function ($query) {
                $query->where('status', ContentStatus::PUBLISHED->value);
            })
            ->orderBy('id', 'desc')
            ->first();

        $nextArticle = ArticleTranslation::with('article')
            ->where('locale', $currentLocale)
            ->where('status', ContentStatus::PUBLISHED->value)
            ->where('id', '>', $trans->id)
            ->whereHas('article', function ($query) {
                $query->where('status', ContentStatus::PUBLISHED->value);
            })
            ->orderBy('id', 'asc')
            ->first();

        $initialProgress = auth()->check()
            ? $trans->article->readingProgressPercentFor(auth()->id())
            : 0;

        return view('articles.show', [
            'article_trans'   => $trans,
            'relatedArticles' => $relatedArticles,
            'previousArticle' => $previousArticle,
            'nextArticle'     => $nextArticle,

            'progressType'    => 'article',
            'progressId'      => $trans->article->id,
            'initialProgress' => $initialProgress,
        ]);
    }
}
