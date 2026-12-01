<?php

namespace App\Models\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

trait HasStandardMediaConversions
{
    public function registerStandardMediaConversions(
        ?Media $media = null,
        array $coverCollections = ['featured_imgs', 'cover_imgs'],
        array $contentCollections = ['content_imgs']
    ): void {
        // تحويلات الصور البارزة / الأغلفة
        foreach ($coverCollections as $collection) {
            $this->addMediaConversion('thumb')
                ->performOnCollections($collection)
                ->fit(Fit::Contain, 150, 225)
                ->quality(90)
                ->format('webp')
                ->nonQueued();

            $this->addMediaConversion('medium')
                ->performOnCollections($collection)
                ->fit(Fit::Contain, 400, 600)
                ->quality(92)
                ->format('webp')
                ->nonQueued();

            $this->addMediaConversion('large')
                ->performOnCollections($collection)
                ->fit(Fit::Contain, 800, 1200)
                ->quality(95)
                ->format('webp')
                ->nonQueued();
        }

        // تحويلات صور المحتوى الداخلي (للمقالات والألعاب وملخصات الوسائط)
        foreach ($contentCollections as $collection) {
            foreach ([375, 768, 1200] as $width) {
                $this->addMediaConversion("content_{$width}w")
                    ->performOnCollections($collection)
                    ->width($width)
                    ->quality(90)
                    ->format('webp')
                    ->nonQueued();
            }
        }
    }
}
