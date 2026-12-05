<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Support\Facades\Blade;

class ArticleContentRenderer
{
    public static function render(string $html, Article $article, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        // تحميل المواقع المرتبطة بالمقالة وترجماتها للغة الحالية
        $locations = $article->locations()
            ->with(['translations' => function ($q) use ($locale) {
                $q->where('locale', $locale);
            }])
            ->get()
            ->keyBy('id');

        $counter = 0;

        return preg_replace_callback('/\[location[:\s]+id=["\']?(\d+)["\']?\]|\[location:(\d+)\]/i', function ($matches) use ($locations, $article, &$counter) {
            $locationId = (int) ($matches[1] ?: ($matches[2] ?? 0));
            $location = $locations->get($locationId);

            if (!$location) {
                return '';
            }

            $counter++;
            $trans = $location->translations->first();
            $title = $trans->title ?? __('Location #:id', ['id' => $location->id]);
            $description = $trans->description ?? '';
            $mapDomId = "inline-loc-map-{$article->id}-{$location->id}-{$counter}";

            return Blade::render('partials.article-inline-location-map', [
                'mapDomId' => $mapDomId,
                'location' => $location,
                'title' => $title,
                'description' => $description,
            ]);
        }, $html);
    }
}
