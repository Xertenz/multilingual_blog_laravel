<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class UpdateStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $story = $this->route('story');

        if (! $user || ! $story) {
            return false;
        }

        if (method_exists($user, 'isBanned') && $user->isBanned()) {
            return false;
        }

        $isStaff = method_exists($user, 'hasRole') && $user->hasRole(['super-admin', 'editor']);

        return $isStaff || (int) $story->user_id === (int) $user->id;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title'    => $this->cleanText($this->input('title')),
            'synopsis' => $this->input('synopsis') !== null
                ? $this->cleanText($this->input('synopsis'))
                : null,
        ]);
    }

    public function rules(): array
    {
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        return [
            'title'        => ['required', 'string', 'min:3', 'max:255'],
            'type'         => ['required', Rule::in(['short_story', 'novel'])],
            'locale'       => ['required', 'string', Rule::in($validLocales)],
            'category_id'  => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(
                    fn($q) => $q->where('section', 'story')->where('is_active', true)
                ),
            ],
            'tags'         => ['nullable', 'array', 'max:5'],
            'tags.*'       => [
                'integer',
                Rule::exists('tags', 'id')->where(
                    fn($q) => $q->where('section', 'story')->where('is_active', true)
                ),
            ],
            'synopsis'     => ['nullable', 'string', 'max:5000'],
            'is_completed' => ['nullable', 'boolean'],
            'cover_image'  => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=200,min_height=200,max_width=4000,max_height=4000',
            ],
            'action'       => ['nullable', Rule::in(['keep', 'submit'])],
        ];
    }

    private function cleanText(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $cleaned = strip_tags($value);
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $cleaned) ?? '';

        return trim($cleaned);
    }
}
