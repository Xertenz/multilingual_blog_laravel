<?php

namespace Database\Factories;

use App\Models\CategoryTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 */
class CategoryTranslationFactory extends Factory
{
    protected $model = CategoryTranslation::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);
        $slug = Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 99999);
        $desc = fake()->sentence(14);

        return [
            'locale'              => 'en',
            'slug'                => $slug,
            'name'                => Str::title($name),
            'description'         => $desc,
            'meta_title'          => Str::limit(Str::title($name), 120),
            'meta_description'    => Str::limit($desc, 200),
        ];
    }
}
