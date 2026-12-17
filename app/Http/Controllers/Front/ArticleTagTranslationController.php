<?php

namespace App\Http\Controllers\Front;

use App\Enums\CaseStatus;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\TagTranslation;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class ArticleTagTranslationController extends Controller
{
    public function show(Request $request, int $tag_trans_id, ?string $slug = null)
    {
        $tag_trans = TagTranslation::with([
            'tag' => function ($query) {
                $query->where('section', 'article');
            },
            'tag.translations',
        ])->find($tag_trans_id);

        if (!$tag_trans || !$tag_trans->tag) {
            return to_route('home.index');
        }

        $currentLocale = LaravelLocalization::getCurrentLocale();

        if ($tag_trans->locale !== $currentLocale) {
            $target_trans = $tag_trans->tag->translations
                ? $tag_trans->tag->translations->firstWhere('locale', $currentLocale)
                : null;

            if ($target_trans) {
                return redirect()->route('article-tags.show', [
                    'id'   => $target_trans->id,
                    'slug' => $target_trans->slug,
                ]);
            }

            return to_route('home.index')->with('info', __('This tag is not available in your language.'));
        }

        if (empty($slug) || $tag_trans->slug !== $slug) {
            return redirect()->route('article-tags.show', [
                'id'   => $tag_trans->id,
                'slug' => $tag_trans->slug,
            ], 301);
        }

        $tagId = $tag_trans->tag_id ?? $tag_trans->tag->id;
        $published = ContentStatus::PUBLISHED->value;
        $selectedCaseStatus = CaseStatus::tryFrom((string) $request->query('case_status'));

        $relations = [
            'translations' => function ($query) use ($currentLocale, $published) {
                $query->where('locale', $currentLocale)->where('status', $published);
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

        $articles = Article::with($relations)
            ->where('status', $published)
            ->when($selectedCaseStatus, function ($query) use ($selectedCaseStatus) {
                $query->where('case_status', $selectedCaseStatus->value);
            })
            ->whereHas('translations', function ($query) use ($currentLocale, $published) {
                $query->where('locale', $currentLocale)->where('status', $published);
            })
            ->whereHas('tags', function ($query) use ($tagId) {
                $query->where('tags.id', $tagId)
                    ->where('tags.section', 'article');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('articles.tag', compact('tag_trans', 'articles', 'selectedCaseStatus'));
    }
}
