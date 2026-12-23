@extends('layouts.main')

@php
    $hasFilters = (bool) (request('type') || request('locale') || request('completed'));
@endphp

@section('title', __('pages/stories/index.page_title') . ' - ' . config('app.name'))

@section('content')
<div class="container mx-auto px-4 py-8 space-y-6">

    <!-- رأس صفحة القصص -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl shadow-md">
        <div class="px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                    <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                        {{ __('pages/stories/index.heading') }}
                    </h1>
                </div>

                <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                    {{ __('pages/stories/index.subtitle') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0 self-start md:self-center">
                <span class="inline-flex items-center px-2.5 py-1.5 bg-slate-900 text-gray-300 text-[11px] rounded-lg border border-slate-800">
                    {{ $stories->total() }}
                </span>

                @if(Route::has('stories.create'))
                    <a href="{{ route('stories.create') }}"
                       class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-[11px] font-semibold rounded-lg transition-colors">
                        {{ __('pages/stories/index.write_story') }}
                    </a>
                @endif
            </div>
        </div>

        <!-- شريط التصفية -->
        <form method="GET"
              action="{{ route('stories.index') }}"
              class="bg-[#0a0f1f]/75 border-t border-slate-800/90 px-5 py-3 flex flex-wrap items-center gap-2.5 text-xs">
            <select name="type" class="rounded-lg bg-slate-900 border border-slate-700 px-3 py-1.5 text-slate-200">
                <option value="">{{ __('pages/stories/index.all_types') }}</option>
                <option value="short_story" @selected(($type ?? request('type')) === 'short_story')>
                    {{ __('pages/stories/index.short_story') }}
                </option>
                <option value="novel" @selected(($type ?? request('type')) === 'novel')>
                    {{ __('pages/stories/index.novel') }}
                </option>
            </select>

            {{--
            @if(isset($locales))
                <select name="locale" class="rounded-lg bg-slate-900 border border-slate-700 px-3 py-1.5 text-slate-200">
                    <option value="">{{ __('pages/stories/index.all_languages') }}</option>
                    @foreach($locales as $localeCode => $localeInfo)
                        <option value="{{ $localeCode }}" @selected(($locale ?? request('locale')) === $localeCode)>
                            {{ $localeInfo['native'] ?? strtoupper($localeCode) }}
                        </option>
                    @endforeach
                </select>
            @endif
            --}}

            @if(isset($locales))
                <x-locale-filter-dropdown
                    :locales="$locales"
                    :selected="$locale ?? request('locale')"
                    :all-label="__('pages/stories/index.all_languages')"
                />
            @endif

            <label class="inline-flex items-center gap-1.5 text-slate-300 cursor-pointer">
                <input type="checkbox"
                       name="completed"
                       value="1"
                       @checked(($completed ?? request('completed')) === '1')
                       class="rounded border-slate-700 bg-slate-900">
                <span>{{ __('pages/stories/show.completed') }}</span>
            </label>

            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition">
                {{ __('pages/stories/index.filter') }}
            </button>

            @if($hasFilters)
                <a href="{{ route('stories.index') }}"
                   class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition">
                    {{ __('pages/stories/index.reset') }}
                </a>
            @endif
        </form>
    </div>

    <!-- شبكة القصص -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($stories as $story)
            @php
                $coverUrl = $story->hasMedia('cover_imgs')
                    ? ($story->getFirstMediaUrl('cover_imgs', 'medium') ?: $story->getFirstMediaUrl('cover_imgs'))
                    : asset('images/default-article.jpg');
                $progress = (int) ($storyProgressMap[$story->id] ?? 0);
                $storyDir = in_array($story->locale, ['ar', 'fa', 'ur'], true) ? 'rtl' : 'ltr';
                $chaptersCount = $story->type === 'short_story'
                    ? max(1, (int) ($story->published_chapters_count ?? 0))
                    : (int) ($story->published_chapters_count ?? 0);
            @endphp

            <a href="{{ route('stories.show', ['id' => $story->id, 'slug' => $story->slug]) }}"
               class="group relative bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative h-48 w-full overflow-hidden bg-slate-950">
                        <img src="{{ $coverUrl }}"
                             alt="{{ $story->title }}"
                             loading="lazy"
                             class="w-full h-full object-cover opacity-85 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent"></div>

                        <span class="absolute top-3 left-3 z-10 bg-slate-950/85 border border-slate-800 text-slate-200 text-[10px] font-semibold px-2 py-0.5 rounded-md">
                            {{ $story->type === 'novel' ? __('pages/stories/index.novel') : __('pages/stories/index.short_story') }}
                        </span>

                        <span class="absolute top-3 right-3 z-10 bg-slate-950/85 border border-slate-800 text-gray-300 text-[10px] uppercase px-2 py-0.5 rounded-md">
                            {{ $story->locale }}
                        </span>
                    </div>

                    @if($progress > 0)
                        <x-reading-progress-bar type="story" :model="$story" :progress="$progress" height="3px" />
                    @endif

                    <div class="p-4">
                        <h2 dir="{{ $storyDir }}" class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                            {{ $story->title }}
                        </h2>
                        <p dir="{{ $storyDir }}" class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                            {{ $story->synopsis ? Str::limit(strip_tags($story->synopsis), 120) : __('pages/stories/show.no_synopsis') }}
                        </p>
                    </div>
                </div>

                <div class="p-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
                    <span class="truncate max-w-[140px]">
                        {{ $story->author?->name ?? __('pages/stories/index.anonymous') }}
                    </span>
                    <span class="text-red-500 font-semibold">
                        {{ __('pages/stories/index.chapters_short', ['count' => $chaptersCount]) }}
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full py-12 px-4 text-center bg-[#0f1526] border border-slate-800 rounded-xl text-sm text-gray-400">
                {{ __('pages/stories/index.empty') }}
            </div>
        @endforelse
    </div>

    @if($stories->hasPages())
        <div class="mt-8">
            {{ $stories->links() }}
        </div>
    @endif
</div>
@endsection