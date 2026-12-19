@props([
    'faqs' => [],
    'title' => null,
    'withSchema' => true,
    'openFirst' => false,
])

@php
    $rawFaqs = $faqs;

    if (is_string($rawFaqs)) {
        $decoded = json_decode($rawFaqs, true);
        $rawFaqs = is_array($decoded) ? $decoded : [];
    }

    if ($rawFaqs instanceof \Illuminate\Support\Collection) {
        $rawFaqs = $rawFaqs->toArray();
    }

    $items = collect(is_array($rawFaqs) ? $rawFaqs : [])
        ->map(function ($item) {
            if (!is_array($item)) {
                return null;
            }

            $question = trim((string) ($item['question'] ?? ''));
            $answer = trim((string) ($item['answer'] ?? ''));

            if ($question === '' || $answer === '') {
                return null;
            }

            return [
                'question' => $question,
                'answer'   => $answer,
            ];
        })
        ->filter()
        ->values();

    $heading = $title ?? __('common.faq_heading');
    if ($heading === 'common.faq_heading') {
        $heading = 'FAQ';
    }

    $schemaEntities = $items->map(function ($item) {
        $plainAnswer = trim(preg_replace('/\s+/u', ' ', strip_tags($item['answer'])));
        $plainQuestion = trim(preg_replace('/\s+/u', ' ', strip_tags($item['question'])));

        return [
            '@type' => 'Question',
            'name' => $plainQuestion,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $plainAnswer,
            ],
        ];
    })->all();
@endphp

@if($items->isNotEmpty())
    <section
        id="faqSection"
        aria-labelledby="faqHeading"
        class="mt-8 bg-[#0f1526] border border-slate-800 rounded-xl p-6 shadow-md"
    >
        <div class="flex items-center justify-between gap-3 border-b border-slate-800/80 pb-3.5 mb-5">
            <h2 id="faqHeading" class="text-base sm:text-lg font-bold text-white flex items-center gap-2.5">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <span>{{ $heading }}</span>
            </h2>

            <span class="text-xs font-semibold text-slate-400 bg-slate-900 border border-slate-800 px-2.5 py-0.5 rounded-full">
                {{ $items->count() }}
            </span>
        </div>

        <div class="space-y-3">
            @foreach($items as $index => $faq)
                @php
                    $isOpenByDefault = $openFirst && $index === 0;
                    $panelId = 'faq-panel-' . $index;
                @endphp

                <details
                    @if($isOpenByDefault) open @endif
                    class="group bg-slate-900/70 border border-slate-800 hover:border-slate-700 rounded-xl overflow-hidden transition-colors"
                >
                    <summary
                        aria-controls="{{ $panelId }}"
                        class="list-none cursor-pointer select-none px-4 py-3.5 flex items-center justify-between gap-4 text-sm sm:text-base font-bold text-slate-100 hover:text-white transition-colors [&::-webkit-details-marker]:hidden"
                    >
                        <span class="leading-snug">{{ $faq['question'] }}</span>

                        <span class="w-6 h-6 rounded-lg bg-slate-800/90 border border-slate-700/70 flex items-center justify-center shrink-0 text-slate-400 group-open:text-red-400 group-open:border-red-600/40 transition-colors">
                            <svg
                                class="w-4 h-4 transition-transform duration-200 group-open:rotate-180"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>

                    {{--
                    <div
                        id="{{ $panelId }}"
                        class="px-4 pb-4 pt-1 text-sm text-slate-300 leading-relaxed border-t border-slate-800/60 prose prose-invert prose-sm max-w-none prose-a:text-red-400 hover:prose-a:text-red-300"
                    >
                        {!! \Illuminate\Support\Str::of($faq['answer'])->contains('<')
                            ? $faq['answer']
                            : nl2br(e($faq['answer'])) !!}
                    </div>
                    --}}

                    <div
                        id="{{ $panelId }}"
                        class="px-4 pb-4 pt-1 text-sm text-slate-300 leading-relaxed border-t border-slate-800/60 whitespace-pre-line"
                    >
                        {{ $faq['answer'] }}
                    </div>

                </details>
            @endforeach
        </div>
    </section>

    @if($withSchema && !empty($schemaEntities))
        @push('scripts')
            <script type="application/ld+json">
                {!! json_encode([
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $schemaEntities,
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
            </script>
        @endpush
    @endif
@endif