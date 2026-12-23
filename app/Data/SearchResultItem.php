<?php

namespace App\Data;

use Carbon\CarbonInterface;

final readonly class SearchResultItem
{
    public function __construct(
        public string $section,          // articles | books | games | media | community | stories
        public string $sectionLabel,     // اسم القسم المترجم
        public int|string $id,
        public string $title,
        public string $excerpt,
        public string $url,
        public string $image,
        public ?string $locale = null,
        public ?string $categoryName = null,
        public ?string $authorName = null,
        public ?CarbonInterface $date = null,
    ) {}
}
