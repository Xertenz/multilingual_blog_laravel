<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChapterRequest extends FormRequest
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
            'title'   => $this->cleanText($this->input('title')),
            'content' => $this->cleanBody($this->input('content')),
        ]);
    }

    public function rules(): array
    {
        return [
            'title'   => ['required', 'string', 'min:2', 'max:255'],
            'content' => ['required', 'string', 'min:50', 'max:200000'],
            'action'  => ['nullable', Rule::in(['draft', 'submit'])],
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

    private function cleanBody(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        // إزالة أي وسوم HTML أو سكربتات مع الحفاظ على فواصل الأسطر العادية
        $cleaned = strip_tags($value);
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $cleaned) ?? '';

        return trim($cleaned);
    }
}
