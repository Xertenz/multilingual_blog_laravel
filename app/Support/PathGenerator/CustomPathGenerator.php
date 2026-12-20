<?php

namespace App\Support\PathGenerator;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class CustomPathGenerator implements PathGenerator
{
    public function getPath(Media $media): string
    {
        $section = $this->resolveSection($media);
        $collectionFolder = $this->resolveCollectionFolder($media->collection_name);
        $date = $media->created_at ?? now();

        return sprintf(
            '%s/%s/%d/%02d/',
            $section,
            $collectionFolder,
            (int) $date->format('Y'),
            (int) $date->format('m')
        );
    }

    public function getPathForConversions(Media $media): string
    {
        return $this->getPath($media) . 'conversions/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getPath($media) . 'responsive/';
    }

    private function resolveSection(Media $media): string
    {
        $modelClass = $media->model_type;

        $modelMap = [
            \App\Models\Article::class => 'articles',
            \App\Models\ArticleTranslation::class => 'articles',
            \App\Models\Game::class => 'games',
            \App\Models\GameTranslation::class => 'games',
            \App\Models\MediaSummary::class => 'media-summaries',
            \App\Models\MediaSummaryTranslation::class => 'media-summaries',
            \App\Models\Book::class => 'books',
            \App\Models\BookTranslation::class => 'books',
            \App\Models\Category::class => 'categories',

            \App\Models\Story::class => 'stories',
        ];

        if (isset($modelMap[$modelClass])) {
            return $modelMap[$modelClass];
        }

        return str(class_basename($modelClass))->kebab()->plural()->toString();
    }

    private function resolveCollectionFolder(string $collection): string
    {
        return match ($collection) {
            'featured_imgs' => 'featured',
            'cover_imgs' => 'covers',
            'content_imgs' => 'content',
            'category_imgs', 'default' => 'main',
            default => str($collection)->kebab()->toString(),
        };
    }
}
