@extends("layouts.admin.master")
@section('title', __('pages/admin/books.page_title_edit'))

@section('content')
@php
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
    $canModerate = auth()->user()?->hasRole(['super-admin', 'editor']) ?? false;
    $allowedStatuses = $canModerate
        ? \App\Enums\ContentStatus::cases()
        : array_values(array_filter(
            \App\Enums\ContentStatus::cases(),
            fn($s) => in_array($s->value, ['draft', 'pending'], true)
        ));

    $buildSelectStatuses = function (string $currentValue) use ($allowedStatuses) {
        $items = collect($allowedStatuses)->keyBy(fn($s) => $s->value);
        $currentEnum = \App\Enums\ContentStatus::tryFrom($currentValue);
        if ($currentEnum && !$items->has($currentEnum->value)) {
            $items->put($currentEnum->value, $currentEnum);
        }
        return $items->values();
    };

    $canUserEditStatus = function (string $currentValue) use ($canModerate): bool {
        if ($canModerate) {
            return true;
        }
        return in_array($currentValue, ['draft', 'pending'], true);
    };
@endphp

<div class="container mx-auto pb-8 px-4 max-w-4xl">

    <!-- Header -->
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/books.page_title_edit') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/books.page_subtitle_edit') }}</p>
        </div>
        <a href="{{ route('admin.books.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs whitespace-nowrap">
            {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/books.back_to_books') }}
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
            @csrf
            @method('PUT')

            <!-- Global Book Attributes -->
            <!-- Book Category Selection (Unified) -->
            <div class="md:col-span-2">
                <label for="category_id" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.book_category') }}</label>
                <select name="category_id" id="category_id" class="w-full rounded-lg border @error('category_id') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                    <option value="" disabled selected>{{ __('pages/admin/books.select_category_placeholder') }}</option>
                    @foreach($bookCategories as $cat)
                        @php
                            $catName = $cat->currentTranslation?->name
                                ?? $cat->translations->first()?->name
                                ?? $cat->label;
                        @endphp
                        <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $catName }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Book Tags Checkboxes (Unified) -->
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.book_tags') }}</label>
                <div class="flex flex-wrap gap-2 p-3 bg-white rounded-lg border border-slate-200">
                    @php
                        $selectedTags = old('tags', $book->tags->pluck('id')->toArray());
                    @endphp
                    @forelse($tags as $tag)
                        @php
                            $tagName = $tag->currentTranslation?->name
                                ?? $tag->translations->first()?->name
                                ?? $tag->label;
                        @endphp
                        <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer bg-slate-50 px-2.5 py-1.5 rounded-md border border-slate-200 hover:bg-slate-100 transition">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span>{{ $tagName }}</span>
                        </label>
                    @empty
                        <span class="text-xs text-slate-400">{{ __('pages/admin/books.no_tags_available') }}</span>
                    @endforelse
                </div>
                @error('tags')
                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">{{ __('pages/admin/books.general_information') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200 items-center">

                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.internal_title') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="label" value="{{ old('label', $book->label ?? '') }}" class="w-full rounded-lg border @error('label') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.internal_title_placeholder') }}" autocomplete="off">
                        @error('label')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-slate-400 mt-1">{{ __('pages/admin/books.internal_title_hint') }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.published_year') }}</label>
                        <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}" class="w-full rounded-lg border @error('published_year') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.published_year_placeholder') }}">
                        @error('published_year')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.pages_count') }}</label>
                        <input type="number" name="pages_count" value="{{ old('pages_count', $book->pages_count) }}" class="w-full rounded-lg border @error('pages_count') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.pages_count_placeholder') }}">
                        @error('pages_count')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    @php
                        $currentBookStatus = $book->status instanceof \App\Enums\ContentStatus
                            ? $book->status->value
                            : (string) ($book->status ?? \App\Enums\ContentStatus::DRAFT->value);
                        $canEditBookStatus = $canUserEditStatus($currentBookStatus);
                        $bookStatusOptions = $buildSelectStatuses(old('status', $currentBookStatus));
                    @endphp
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.book_status') }}</label>
                        <select name="status"
                                @unless($canEditBookStatus) disabled @endunless
                                class="w-full rounded-lg border @error('status') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition {{ $canEditBookStatus ? 'bg-white' : 'bg-slate-100 text-slate-600 cursor-not-allowed' }}">
                            @foreach($bookStatusOptions as $statusCase)
                                @php
                                    $statusText = match($statusCase->value) {
                                        'published' => __('pages/admin/books.status_published'),
                                        'pending'   => __('pages/admin/books.status_pending'),
                                        'rejected'  => __('pages/admin/books.status_rejected'),
                                        default     => __('pages/admin/books.status_draft'),
                                    };
                                @endphp
                                <option value="{{ $statusCase->value }}" {{ old('status', $currentBookStatus) === $statusCase->value ? 'selected' : '' }}>
                                    {{ $statusText }}
                                </option>
                            @endforeach
                        </select>
                        @unless($canEditBookStatus)
                            <input type="hidden" name="status" value="{{ $currentBookStatus }}">
                        @endunless
                        @error('status')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.main_cover_fallback') }}</label>
                        <div class="flex items-center gap-3">
                            @if($book->hasMedia('cover_imgs'))
                                <img src="{{ $book->getFirstMediaUrl('cover_imgs', 'thumb') }}" alt="{{ __('pages/admin/books.main_cover_alt') }}" class="w-10 h-14 object-cover rounded border border-slate-200">
                            @endif
                            <input type="file" name="cover_image" class="w-full text-xs text-slate-500 file:me-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 cursor-pointer">
                        </div>
                        @error('cover_image')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Vertical Translations Sections -->
            @foreach($locales as $localeCode => $properties)
                @php
                    $translation = $book->translations->where('locale', $localeCode)->first();
                    $upperLocale = strtoupper($localeCode);
                @endphp
                <div class="border-t border-slate-200 pt-6">
                    <!-- Section Title for Language -->
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-md border border-indigo-100">
                            {{ $upperLocale }}
                        </span>
                        <h2 class="text-sm font-bold text-slate-800">
                            {{ __('pages/admin/books.language_translation', ['lang' => $properties['native']]) }}
                        </h2>
                    </div>

                    <div class="space-y-4 p-4 bg-slate-50/50 rounded-xl border border-slate-200">
                        <!-- Title & Author -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.book_title_lang', ['lang' => $upperLocale]) }} <span class="text-red-500">*</span></label>
                                <input type="text" name="translations[{{ $localeCode }}][title]" value="{{ old("translations.{$localeCode}.title", $translation->title ?? '') }}" class="w-full rounded-lg border @error("translations.{$localeCode}.title") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.book_title_placeholder') }}">
                                @error("translations.{$localeCode}.title")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.author_name_lang', ['lang' => $upperLocale]) }} <span class="text-red-500">*</span></label>
                                <input type="text" name="translations[{{ $localeCode }}][author]" value="{{ old("translations.{$localeCode}.author", $translation->book_author ?? '') }}" class="w-full rounded-lg border @error("translations.{$localeCode}.author") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.author_name_placeholder') }}">
                                @error("translations.{$localeCode}.author")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Cover Image for this translation -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.cover_image_lang', ['lang' => $upperLocale]) }}</label>
                            <div class="flex items-center gap-3">
                                @if($translation && $translation->hasMedia('cover_imgs'))
                                    <img src="{{ $translation->getFirstMediaUrl('cover_imgs', 'thumb') }}" alt="{{ __('pages/admin/books.translation_cover_alt') }}" class="w-10 h-14 object-cover rounded border border-slate-200">
                                @endif
                                <input type="file" name="translations[{{ $localeCode }}][cover_image]" class="w-full text-xs text-slate-500 file:me-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 cursor-pointer">
                            </div>
                            @error("translations.{$localeCode}.cover_image")
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Affiliate URL & Pricing -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.affiliate_url_lang', ['lang' => $upperLocale]) }}</label>
                                <input type="url" name="translations[{{ $localeCode }}][affiliate_url]" value="{{ old("translations.{$localeCode}.affiliate_url", $translation->affiliate_url ?? '') }}" placeholder="{{ __('pages/admin/books.affiliate_url_placeholder') }}" class="w-full rounded-lg border @error("translations.{$localeCode}.affiliate_url") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                                @error("translations.{$localeCode}.affiliate_url")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.price') }}</label>
                                        <input type="number" step="0.01" name="translations[{{ $localeCode }}][price]" value="{{ old("translations.{$localeCode}.price", $translation->price ?? '') }}" class="w-full rounded-lg border @error("translations.{$localeCode}.price") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.price_placeholder') }}">
                                        @error("translations.{$localeCode}.price")
                                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.currency') }}</label>
                                        <input type="text" name="translations[{{ $localeCode }}][currency]" value="{{ old("translations.{$localeCode}.currency", $translation->currency ?? 'USD') }}" class="w-full rounded-lg border @error("translations.{$localeCode}.currency") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.currency_placeholder') }}">
                                        @error("translations.{$localeCode}.currency")
                                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php
                            $currentTransStatus = $translation?->status instanceof \App\Enums\ContentStatus
                                ? $translation->status->value
                                : (string) ($translation?->status ?? \App\Enums\ContentStatus::DRAFT->value);
                            $canEditTransStatus = $canUserEditStatus($currentTransStatus);
                            $transStatusOptions = $buildSelectStatuses(old("translations.{$localeCode}.status", $currentTransStatus));
                        @endphp
                        <!-- Slug & Translation Status -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.slug_lang', ['lang' => $upperLocale]) }}</label>
                                <input type="text" name="translations[{{ $localeCode }}][slug]" value="{{ old("translations.{$localeCode}.slug", $translation->slug ?? '') }}" placeholder="{{ __('pages/admin/books.slug_placeholder') }}" class="w-full rounded-lg border @error("translations.{$localeCode}.slug") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                                @error("translations.{$localeCode}.slug")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.status_lang', ['lang' => $upperLocale]) }}</label>
                                <select name="translations[{{ $localeCode }}][status]"
                                        @unless($canEditTransStatus) disabled @endunless
                                        class="w-full rounded-lg border @error("translations.{$localeCode}.status") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition {{ $canEditTransStatus ? 'bg-white' : 'bg-slate-100 text-slate-600 cursor-not-allowed' }}">
                                    @foreach($transStatusOptions as $statusCase)
                                        @php
                                            $statusText = match($statusCase->value) {
                                                'published' => __('pages/admin/books.status_published'),
                                                'pending'   => __('pages/admin/books.status_pending'),
                                                'rejected'  => __('pages/admin/books.status_rejected'),
                                                default     => __('pages/admin/books.status_draft'),
                                            };
                                        @endphp
                                        <option value="{{ $statusCase->value }}" {{ old("translations.{$localeCode}.status", $currentTransStatus) === $statusCase->value ? 'selected' : '' }}>
                                            {{ $statusText }}
                                        </option>
                                    @endforeach
                                </select>
                                @unless($canEditTransStatus)
                                    <input type="hidden" name="translations[{{ $localeCode }}][status]" value="{{ $currentTransStatus }}">
                                @endunless
                                @error("translations.{$localeCode}.status")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        @if(!empty($translation?->rejection_reason))
                            <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3 text-xs">
                                <div class="font-semibold mb-1">Rejection Reason ({{ $upperLocale }})</div>
                                <p class="leading-relaxed">{{ $translation->rejection_reason }}</p>
                            </div>
                        @endif

                        @hasanyrole('super-admin|editor')
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Rejection Reason ({{ $upperLocale }}) — optional</label>
                                <textarea name="translations[{{ $localeCode }}][rejection_reason]" rows="2"
                                        class="w-full rounded-lg border border-slate-300 focus:border-rose-500 text-xs p-2.5 outline-none transition bg-white"
                                        placeholder="Write rejection reason if status is rejected...">{{ old("translations.{$localeCode}.rejection_reason", $translation->rejection_reason ?? '') }}</textarea>
                            </div>
                        @endhasanyrole

                        <!-- Summary -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/books.summary_lang', ['lang' => $upperLocale]) }}</label>
                            <textarea name="translations[{{ $localeCode }}][summary]" rows="5" class="w-full rounded-lg border @error("translations.{$localeCode}.summary") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm p-3 outline-none transition bg-white" placeholder="{{ __('pages/admin/books.summary_placeholder') }}">{{ old("translations.{$localeCode}.summary", $translation->summary ?? '') }}</textarea>
                            @error("translations.{$localeCode}.summary")
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @include('admin.partials.faqs-repeater', [
                            'faqs' => $translation->faqs ?? [],
                            'namePrefix' => "translations.{$localeCode}.faqs",
                            'localeLabel' => $upperLocale,
                            'variant' => 'utility',
                            'cardClass' => 'pt-3 border-t border-slate-200',
                            'titleClass' => 'text-xs font-semibold text-slate-600',
                        ])
                    </div>
                </div>
            @endforeach

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.books.index') }}" class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 transition text-sm">
                    {{ __('pages/admin/books.cancel') }}
                </a>
                <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700 transition text-sm shadow-2xs cursor-pointer">
                    {{ __('pages/admin/books.update_book') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/components/faqs-repeater.js'])
@endpush