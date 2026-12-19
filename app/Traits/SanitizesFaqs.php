<?php

namespace App\Traits;

trait SanitizesFaqs
{
    protected function sanitizeFaqs(mixed $faqs): array
    {
        if (!is_array($faqs)) {
            return [];
        }

        return collect($faqs)
            ->map(function ($item) {
                if (!is_array($item)) {
                    return null;
                }

                $question = trim((string) ($item['question'] ?? ''));
                $answer   = trim((string) ($item['answer'] ?? ''));

                if ($question === '' && $answer === '') {
                    return null;
                }

                return [
                    'question' => $question,
                    'answer'   => $answer,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
