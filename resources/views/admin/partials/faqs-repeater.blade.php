@props([
    'faqs' => [],
    'namePrefix' => 'faqs',
    'localeLabel' => null,
    'variant' => 'input-field', // 'input-field' | 'utility'
    'cardClass' => 'section-card',
    'titleClass' => 'section-title mb-0',
    'showMoveButtons' => true,
])

@php
    $dotPrefix = str_replace(['[', ']'], ['.', ''], trim($namePrefix, '.'));
    $dotPrefix = preg_replace('/\.+/', '.', $dotPrefix);

    $rawFaqs = $faqs instanceof \Illuminate\Support\Collection
        ? $faqs->toArray()
        : (is_array($faqs) ? $faqs : []);

    $initialFaqs = collect(old($dotPrefix, $rawFaqs))
        ->map(fn ($row) => [
            'question' => is_array($row)
                ? ($row['question'] ?? '')
                : (string) data_get($row, 'question', ''),
            'answer' => is_array($row)
                ? ($row['answer'] ?? '')
                : (string) data_get($row, 'answer', ''),
        ])
        ->values()
        ->all();

    $segments = array_values(array_filter(explode('.', $dotPrefix), fn ($s) => $s !== ''));
    $inputNameBase = $segments[0] ?? 'faqs';
    foreach (array_slice($segments, 1) as $seg) {
        $inputNameBase .= "[{$seg}]";
    }

    $fieldErrors = [];
    foreach ($errors->getMessages() as $key => $messages) {
        if (str_starts_with($key, $dotPrefix . '.')) {
            $fieldErrors[substr($key, strlen($dotPrefix) + 1)] = $messages;
        }
    }

    $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE;
@endphp

<div
    class="{{ $cardClass }}"
    data-faq-repeater
    data-name-base="{{ $inputNameBase }}"
    data-variant="{{ $variant }}"
    data-show-move="{{ $showMoveButtons ? '1' : '0' }}"
    data-initial-faqs="{{ json_encode($initialFaqs, $jsonFlags) }}"
    data-errors="{{ json_encode($fieldErrors, $jsonFlags) }}"
    data-labels="{{ json_encode([
        'questionPlaceholder' => __('pages/admin/articles.faq_question_placeholder'),
        'answerPlaceholder'   => __('pages/admin/articles.faq_answer_placeholder'),
        'remove'              => __('pages/admin/articles.remove_faq'),
    ], $jsonFlags) }}"
>
    <div class="flex items-center justify-between gap-2 mb-3">
        <div class="{{ $titleClass }}">
            <span>{{ __('pages/admin/articles.faqs') }}@if($localeLabel) ({{ $localeLabel }})@endif</span>
        </div>
        <button type="button" data-add-faq class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-white border border-slate-300 px-2.5 py-1 rounded-lg">
            + {{ __('pages/admin/articles.add_faq') }}
        </button>
    </div>

    <div data-faq-items class="space-y-2.5"></div>

    @error($dotPrefix)
        <div class="error-message mt-2">{{ $message }}</div>
    @enderror
</div>