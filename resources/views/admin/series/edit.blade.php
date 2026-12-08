@extends('layouts.admin.master')

@section('title', 'Edit Series')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Edit Series: {{ $series->currentTranslation->title ?? ($series->translations->first()->title ?? $series->label) }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Update series translations, status, and connected items.</p>
        </div>
        <a href="{{ route('admin.series.index') }}" class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
            &larr; Back to Series
        </a>
    </div>

    <form action="{{ route('admin.series.update', $series->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- General Information --}}
        <div class="bg-white shadow rounded-xl p-6 border border-slate-200 space-y-4">
            <h2 class="text-lg font-semibold text-slate-700 pb-2 border-b border-slate-100">General Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Internal Title --}}
                <div class="md:col-span-2">
                    <label for="label" class="block text-xs font-semibold text-slate-600 mb-1">Label (Unique Identifier) <span class="text-red-500">*</span></label>
                    <input type="text" name="label" id="label" value="{{ old('label', $series->label) }}"
                           class="w-full rounded-lg border @error('label') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition"
                           placeholder="e.g., unsolved-mysteries-series">
                    <p class="text-[11px] text-slate-400 mt-1">Used programmatically to identify the series in templates.</p>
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
                    <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="status" class="w-full rounded-lg border @error('status') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                        @foreach(\App\Enums\ContentStatus::cases() as $statusCase)
                            <option value="{{ $statusCase->value }}" {{ old('status', $currentSeriesStatus) === $statusCase->value ? 'selected' : '' }}>
                                {{ ucfirst($statusCase->value) }}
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
                <h2 class="text-lg font-semibold text-slate-700">Translations</h2>
                <p class="text-xs text-slate-500">Leave a language's title blank to remove that translation.</p>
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
                    @endphp
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded text-xs font-bold">
                                {{ strtoupper($localeCode) }}
                            </span>
                            <h3 class="font-bold text-slate-800 text-sm">
                                {{ $properties['native'] ?? strtoupper($localeCode) }}
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Series Title ({{ strtoupper($localeCode) }})</label>
                                <input type="text" name="translations[{{ $localeCode }}][title]"
                                       value="{{ old("translations.{$localeCode}.title", $trans?->title) }}"
                                       dir="{{ $isRtl ? 'rtl' : 'ltr' }}"
                                       class="w-full rounded-lg border @error("translations.{$localeCode}.title") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white"
                                       placeholder="Enter series title">
                                @error("translations.{$localeCode}.title")
                                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Slug ({{ strtoupper($localeCode) }})</label>
                                <input type="text" name="translations[{{ $localeCode }}][slug]"
                                       value="{{ old("translations.{$localeCode}.slug", $trans?->slug) }}"
                                       dir="ltr"
                                       class="w-full rounded-lg border @error("translations.{$localeCode}.slug") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white"
                                       placeholder="Leave blank to auto-generate from title">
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
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Translation Status ({{ strtoupper($localeCode) }})</label>
                            <select name="translations[{{ $localeCode }}][status]"
                                    class="w-full rounded-lg border @error("translations.{$localeCode}.status") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                                @foreach(\App\Enums\ContentStatus::cases() as $statusCase)
                                    <option value="{{ $statusCase->value }}"
                                        {{ old("translations.{$localeCode}.status", $currentTransStatus) === $statusCase->value ? 'selected' : '' }}>
                                        {{ ucfirst($statusCase->value) }}
                                    </option>
                                @endforeach
                            </select>
                            @error("translations.{$localeCode}.status")
                                <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Description ({{ strtoupper($localeCode) }})</label>
                            <textarea name="translations[{{ $localeCode }}][description]" rows="3"
                                      dir="{{ $isRtl ? 'rtl' : 'ltr' }}"
                                      class="w-full rounded-lg border @error("translations.{$localeCode}.description") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white"
                                      placeholder="Optional description...">{{ old("translations.{$localeCode}.description", $trans?->description) }}</textarea>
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
                <h2 class="text-base font-semibold text-slate-700 mb-1">Connected Articles</h2>
                <p class="text-xs text-slate-500 mb-3">Select or update articles in this series.</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($articles as $article)
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="articles[]" value="{{ $article->id }}"
                                   {{ in_array($article->id, $selectedArticles) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">
                                {{ $article->translations->first()->title ?? $article->label ?? ('Untitled Article #' . $article->id) }}
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">No articles available.</p>
                    @endforelse
                </div>
                @error('articles')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Community Cases --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">Connected Community Cases</h2>
                <p class="text-xs text-slate-500 mb-3">Select or update community cases in this series.</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($communityCases as $case)
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="community_cases[]" value="{{ $case->id }}"
                                   {{ in_array($case->id, $selectedCases) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">
                                {{ $case->title ?? ('Case #' . $case->id) }}
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">No community cases available.</p>
                    @endforelse
                </div>
                @error('community_cases')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Books --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">Connected Books</h2>
                <p class="text-xs text-slate-500 mb-3">Select or update books in this series.</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($books as $book)
                        @php
                            $bookTitle = $book->translate(app()->getLocale())->title
                                ?? $book->translations->first()->title
                                ?? $book->label
                                ?? ('Book #' . $book->id);
                        @endphp
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="books[]" value="{{ $book->id }}"
                                   {{ in_array($book->id, $selectedBooks) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">{{ $bookTitle }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">No books available.</p>
                    @endforelse
                </div>
                @error('books')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Games --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">Connected Games</h2>
                <p class="text-xs text-slate-500 mb-3">Select or update games in this series.</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($games as $game)
                        @php
                            $gameTitle = $game->translate(app()->getLocale())->title
                                ?? $game->translations->first()->title
                                ?? $game->label
                                ?? ('Game #' . $game->id);
                        @endphp
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="games[]" value="{{ $game->id }}"
                                   {{ in_array($game->id, $selectedGames) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">{{ $gameTitle }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">No games available.</p>
                    @endforelse
                </div>
                @error('games')
                    <p class="text-red-500 text-[11px] mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Connected Media Summaries --}}
            <div class="bg-white shadow rounded-xl p-6 border border-slate-200">
                <h2 class="text-base font-semibold text-slate-700 mb-1">Connected Media Summaries</h2>
                <p class="text-xs text-slate-500 mb-3">Select or update media summaries in this series.</p>

                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-lg p-3 space-y-2">
                    @forelse($mediaSummaries as $media)
                        @php
                            $mediaTitle = $media->translation->title
                                ?? $media->translations->first()->title
                                ?? $media->label
                                ?? ('Media #' . $media->id);
                        @endphp
                        <label class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-lg cursor-pointer transition">
                            <input type="checkbox" name="media_summaries[]" value="{{ $media->id }}"
                                   {{ in_array($media->id, $selectedMedia) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                            <span class="text-xs text-slate-700 font-medium flex-1">{{ $mediaTitle }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">No media summaries available.</p>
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
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition shadow-sm">
                Update Series
            </button>
        </div>
    </form>
</div>
@endsection