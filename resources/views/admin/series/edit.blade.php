@php
    $pageIsRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);

    $getStatusLabel = function (\App\Enums\ContentStatus $statusCase): string {
        $key = 'pages/admin/series.statuses.' . $statusCase->value;

        return \Illuminate\Support\Facades\Lang::has($key)
            ? __($key)
            : (method_exists($statusCase, 'label') ? $statusCase->label() : ucfirst($statusCase->value));
    };
@endphp

@extends('layouts.admin.master')

@section('title', __('pages/admin/series.edit_title'))

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                {{ __('pages/admin/series.edit_heading_prefix') }} {{ $series->currentTranslation->title ?? ($series->translations->first()->title ?? $series->label) }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('pages/admin/series.edit_subtitle') }}</p>
        </div>
        <a href="{{ route('admin.series.index') }}" class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
            {!! $pageIsRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/series.back_to_series') }}
        </a>
    </div>

    <form action="{{ route('admin.series.update', $series->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- General Information --}}
        <div class="bg-white shadow rounded-xl p-6 border border-slate-200 space-y-4">
            <h2 class="text-lg font-semibold text-slate-700 pb-2 border-b border-slate-100">{{ __('pages/admin/series.general_info_heading') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Internal Title --}}
                <div class="md:col-span-2">
                    <label for="label" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/series.label_field') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="label" id="label" value="{{ old('label', $series->label) }}"
                           class="w-full rounded-lg border @error('label') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition"
                           placeholder="{{ __('pages/admin/series.label_placeholder') }}">
                    <p class="text-[11px] text-slate-400 mt-1">{{ __('pages/admin/series.label_help') }}</p>
                    @error('label')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                @php
                    $currentSeriesStatus = $series->status instanceof \App\Enums\ContentStatus
                        ? $series->status->value
                        : (string) ($series->status ?? \App\Enums\ContentStatus::DRAFT->value);
                @endphp
                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/series.status_field') }} <span class="text-red-500">*</span></label>
                    <select name="status" id="status" class="w-full rounded-lg border @error('status') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                        @foreach(\App\Enums\ContentStatus::cases() as $statusCase)
                            <option value="{{ $statusCase->value }}" {{ old('status', $currentSeriesStatus) === $statusCase->value ? 'selected' : '' }}>
                                {{ $getStatusLabel($statusCase) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Dynamic Translations for All Supported Locales --}}
        <div class="bg-white shadow rounded-xl p-6 border border-slate-200 space-y-6">
            <div class="pb-2 border-b border-slate-100">
                <h2 class="text-lg font-semibold text-slate-700">{{ __('pages/admin/series.translations_heading') }}</h2>
                <p class="text-xs text-slate-500">{{ __('pages/admin/series.edit_translations_hint') }}</p>
                @error('translations')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            @php
                $translations = $series->translations->keyBy('locale');
            @endphp

            <div class="space-y-6">
                @foreach($locales as $localeCode => $properties)
                    @php
                        $trans = $translations->get($localeCode);
                        $isRtl = ($properties['dir'] ?? ($localeCode === 'ar' ? 'rtl' : 'ltr')) === 'rtl';
                        $upperLocale = strtoupper($localeCode);
                    @endphp
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded text-xs font-bold">
                                {{ $upperLocale }}
                            </span>
                            <h3 class="font-bold text-slate-800 text-sm">
                                {{ $properties['native'] ?? $upperLocale }}
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/series.series_title_label', ['locale' => $upperLocale]) }}</label>
                                <input type="text" name="translations[{{ $localeCode }}][title]"
                                       value="{{ old("translations.{$localeCode}.title", $trans?->title) }}"
                                       dir="{{ $isRtl ? 'rtl' : 'ltr' }}"
                                       class="w-full rounded-lg border @error("translations.{$localeCode}.title") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white"
                                       placeholder="{{ __('pages/admin/series.series_title_placeholder') }}">
                                @error("translations.{$localeCode}.title")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/series.slug_label', ['locale' => $upperLocale]) }}</label>
                                <input type="text" name="translations[{{ $localeCode }}][slug]"
                                       value="{{ old("translations.{$localeCode}.slug", $trans?->slug) }}"
                                       dir="ltr"
                                       class="w-full rounded-lg border @error("translations.{$localeCode}.slug") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white"
                                       placeholder="{{ __('pages/admin/series.slug_placeholder') }}">
                                @error("translations.{$localeCode}.slug")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        @php
                            $currentTransStatus = $trans?->status instanceof \App\Enums\ContentStatus
                                ? $trans->status->value
                                : (string) ($trans?->status ?? \App\Enums\ContentStatus::DRAFT->value);
                        @endphp

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/series.translation_status_label', ['locale' => $upperLocale]) }}</label>
                            <select name="translations[{{ $localeCode }}][status]"
                                    class="w-full rounded-lg border @error("translations.{$localeCode}.status") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                                @foreach(\App\Enums\ContentStatus::cases() as $statusCase)
                                    <option value="{{ $statusCase->value }}"
                                        {{ old("translations.{$localeCode}.status", $currentTransStatus) === $statusCase->value ? 'selected' : '' }}>
                                        {{ $getStatusLabel($statusCase) }}
                                    </option>
                                @endforeach
                            </select>
                            @error("translations.{$localeCode}.status")
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/series.description_label', ['locale' => $upperLocale]) }}</label>
                            <textarea name="translations[{{ $localeCode }}][description]" rows="3"
                                      dir="{{ $isRtl ? 'rtl' : 'ltr' }}"
                                      class="w-full rounded-lg border @error("translations.{$localeCode}.description") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white"
                                      placeholder="{{ __('pages/admin/series.description_placeholder') }}">{{ old("translations.{$localeCode}.description", $trans?->description) }}</textarea>
                            @error("translations.{$localeCode}.description")
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Connected Content Items --}}
        @php
            $selectedArticles = old('articles', $series->articles->pluck('id')->toArray());
            $selectedCases = old('community_cases', $series->communityCases->pluck('id')->toArray());
            $selectedBooks = old('books', $series->books->pluck('id')->toArray());
            $selectedGames = old('games', $series->games->pluck('id')->toArray());
            $selectedMedia = old('media_summaries', $series->mediaSummaries->pluck('id')->toArray());
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Connected Articles --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">{{ __('pages/admin/series.connected_articles_heading') }}</h2>
                <p class="text-xs text-slate-500 mb-3">{{ __('pages/admin/series.connected_articles_edit_hint') }}</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($articles as $article)
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="articles[]" value="{{ $article->id }}"
                                   {{ in_array($article->id, $selectedArticles) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">
                                {{ $article->translations->first()->title ?? $article->label ?? __('pages/admin/series.untitled_article', ['id' => $article->id]) }}
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">{{ __('pages/admin/series.no_articles_available') }}</p>
                    @endforelse
                </div>
                @error('articles')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Community Cases --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">{{ __('pages/admin/series.connected_cases_heading') }}</h2>
                <p class="text-xs text-slate-500 mb-3">{{ __('pages/admin/series.connected_cases_edit_hint') }}</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($communityCases as $case)
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="community_cases[]" value="{{ $case->id }}"
                                   {{ in_array($case->id, $selectedCases) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">
                                {{ $case->title ?? __('pages/admin/series.case_fallback_title', ['id' => $case->id]) }}
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">{{ __('pages/admin/series.no_cases_available') }}</p>
                    @endforelse
                </div>
                @error('community_cases')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Books --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">{{ __('pages/admin/series.connected_books_heading') }}</h2>
                <p class="text-xs text-slate-500 mb-3">{{ __('pages/admin/series.connected_books_edit_hint') }}</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($books as $book)
                        @php
                            $bookTitle = $book->translate(app()->getLocale())->title
                                ?? $book->translations->first()->title
                                ?? $book->label
                                ?? __('pages/admin/series.book_fallback_title', ['id' => $book->id]);
                        @endphp
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="books[]" value="{{ $book->id }}"
                                   {{ in_array($book->id, $selectedBooks) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">{{ $bookTitle }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">{{ __('pages/admin/series.no_books_available') }}</p>
                    @endforelse
                </div>
                @error('books')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Games --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">{{ __('pages/admin/series.connected_games_heading') }}</h2>
                <p class="text-xs text-slate-500 mb-3">{{ __('pages/admin/series.connected_games_edit_hint') }}</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($games as $game)
                        @php
                            $gameTitle = $game->translate(app()->getLocale())->title
                                ?? $game->translations->first()->title
                                ?? $game->label
                                ?? __('pages/admin/series.game_fallback_title', ['id' => $game->id]);
                        @endphp
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="games[]" value="{{ $game->id }}"
                                   {{ in_array($game->id, $selectedGames) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">{{ $gameTitle }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">{{ __('pages/admin/series.no_games_available') }}</p>
                    @endforelse
                </div>
                @error('games')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Media Summaries --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">{{ __('pages/admin/series.connected_media_heading') }}</h2>
                <p class="text-xs text-slate-500 mb-3">{{ __('pages/admin/series.connected_media_edit_hint') }}</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($mediaSummaries as $media)
                        @php
                            $mediaTitle = $media->translation->title
                                ?? $media->translations->first()->title
                                ?? $media->label
                                ?? __('pages/admin/series.media_fallback_title', ['id' => $media->id]);
                        @endphp
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="media_summaries[]" value="{{ $media->id }}"
                                   {{ in_array($media->id, $selectedMedia) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">{{ $mediaTitle }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">{{ __('pages/admin/series.no_media_available') }}</p>
                    @endforelse
                </div>
                @error('media_summaries')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.series.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-lg text-sm font-medium transition">
                {{ __('pages/admin/series.cancel_btn') }}
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition shadow-sm cursor-pointer">
                {{ __('pages/admin/series.update_series_btn') }}
            </button>
        </div>
    </form>
</div>
@endsection