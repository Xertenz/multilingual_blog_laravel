<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class MapController extends Controller
{
    public function index()
    {
        $currentLocale = LaravelLocalization::getCurrentLocale() ?: app()->getLocale();

        $translationFilter = function ($q) use ($currentLocale) {
            $q->where('locale', $currentLocale)
                ->where('status', ContentStatus::PUBLISHED->value);
        };

        $articles = Article::with([
            'media',
            'translations' => $translationFilter,
            'locations.translations' => function ($q) use ($currentLocale) {
                $q->where('locale', $currentLocale);
            },
        ])
            ->where('status', ContentStatus::PUBLISHED->value)
            ->whereHas('locations')
            ->whereHas('translations', $translationFilter)
            ->get();

        $mapData = [];

        foreach ($articles as $article) {
            $articleTranslation = $article->translations->first();
            if (!$articleTranslation) {
                continue;
            }

            $featuredMedia = $article->getFirstMedia('featured_imgs');
            $thumbUrl = null;
            if ($featuredMedia) {
                $thumbUrl = $featuredMedia->hasGeneratedConversion('thumb')
                    ? $featuredMedia->getUrl('thumb')
                    : $featuredMedia->getUrl();
            }

            foreach ($article->locations as $location) {
                $locationTranslation = $location->translations->first();

                $mapData[] = [
                    'id' => $article->id,
                    'article_title' => $articleTranslation->title,
                    'location_title' => $locationTranslation->title ?? $articleTranslation->title,
                    'description' => $locationTranslation->description ?? '',
                    'thumb_url' => $thumbUrl,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'url' => route('articles.show', [
                        'id' => $articleTranslation->id,
                        'slug' => $articleTranslation->slug,
                    ]),
                ];
            }
        }

        return view('map', compact('mapData'));
    }
}
