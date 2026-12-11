<?php

namespace App\Http\Controllers\Front;

use App\Enums\CaseStatus;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CaseStatusController extends Controller
{
    public function index(Request $request, string $status)
    {
        $normalizedStatus = strtolower($status);
        $isAllCases = $normalizedStatus === 'all';
        $caseStatus = $isAllCases ? null : CaseStatus::tryFrom($normalizedStatus);

        if (!$isAllCases && !$caseStatus) {
            abort(404);
        }

        $currentLocale = LaravelLocalization::getCurrentLocale() ?: app()->getLocale();
        $publishedStatus = ContentStatus::PUBLISHED->value;

        $rawCategoryId = $request->query('category_id');
        $selectedCategory = null;

        if (!empty($rawCategoryId) && ctype_digit((string) $rawCategoryId)) {
            $selectedCategory = Category::where('section', 'article')
                ->where('is_active', true)
                ->whereHas('translations', function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                })
                ->find((int) $rawCategoryId);
        }

        $categories = Category::where('section', 'article')
            ->where('is_active', true)
            ->whereHas('translations', function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            })
            ->with([
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $articles = Article::with([
            'translations' => function ($query) use ($currentLocale, $publishedStatus) {
                $query->where('locale', $currentLocale)
                    ->where('status', $publishedStatus);
            },
            'category' => function ($query) {
                $query->where('section', 'article')
                    ->where('is_active', true);
            },
            'category.translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
            'media',
            'author',
        ])
            ->where('status', $publishedStatus)
            ->when($caseStatus, function ($query) use ($caseStatus) {
                $query->where('case_status', $caseStatus->value);
            })
            ->whereHas('translations', function ($query) use ($currentLocale, $publishedStatus) {
                $query->where('locale', $currentLocale)
                    ->where('status', $publishedStatus);
            })
            ->when($selectedCategory, function ($query) use ($selectedCategory) {
                $query->where('category_id', $selectedCategory->id);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statusParam = $isAllCases ? 'all' : $caseStatus->value;
        $pageHeading = $caseStatus ? $caseStatus->label() : __('All Cases');
        $pageDescription = $caseStatus
            ? __('All published investigative files currently marked as :status.', ['status' => $caseStatus->label()])
            : __('All published investigative files across all case statuses.');
        $metaDescription = $caseStatus
            ? __(':status cases across the Shadow Files archive.', ['status' => $caseStatus->label()])
            : __('All published cases across the Shadow Files archive.');

        return view('cases.index', compact(
            'caseStatus',
            'isAllCases',
            'statusParam',
            'pageHeading',
            'pageDescription',
            'metaDescription',
            'articles',
            'categories',
            'selectedCategory'
        ));
    }
}
