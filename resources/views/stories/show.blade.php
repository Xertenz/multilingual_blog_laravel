@extends('layouts.main')

@section('title', $story->title)

@section('content')
@php
    $catName = $story->category?->currentTranslation?->name
        ?? $story->category?->translations->firstWhere('locale', app()->getLocale())?->name
        ?? $story->category?->label;
    $storyDir = in_array($story->locale, ['ar', 'fa', 'ur'], true) ? 'rtl' : 'ltr';
    $isOwner = auth()->check() && (int) auth()->id() === (int) $story->user_id;
    $chaptersCount = $story->publishedChapters->count();
    $displayChaptersCount = max(1, $chaptersCount);
    $isSingleChapter = $chaptersCount === 1 && $firstChapter;

    $hasCover = $story->hasMedia('cover_imgs');
    $coverUrl = $hasCover
        ? ($story->getFirstMediaUrl('cover_imgs', 'large')
            ?: $story->getFirstMediaUrl('cover_imgs', 'medium')
            ?: $story->getFirstMediaUrl('cover_imgs'))
        : asset('images/default-article.jpg');

    $storyProgressPercent = null;
    if (auth()->check()) {
        if ($isSingleChapter && method_exists($firstChapter, 'readingProgressPercentFor')) {
            $storyProgressPercent = (int) $firstChapter->readingProgressPercentFor(auth()->id());
        } elseif ($chaptersCount > 1) {
            $sum = $story->publishedChapters->sum(function ($ch) {
                return method_exists($ch, 'readingProgressPercentFor')
                    ? (int) $ch->readingProgressPercentFor(auth()->id())
                    : 0;
            });
            $storyProgressPercent = (int) round($sum / $chaptersCount);
        }
    }
@endphp

@if($isSingleChapter)
    <div class="fixed top-0 left-0 right-0 z-50 h-1 bg-transparent pointer-events-none">
        <div id="storyReadingProgress" class="h-full w-0 bg-red-600 transition-[width] duration-150"></div>
    </div>
@endif

<div class="container mx-auto px-4 py-10 max-w-5xl space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('stories.index') }}" class="inline-block text-xs font-semibold text-slate-400 hover:text-white">
            &larr; {{ __('pages/stories/show.back_to_stories') }}
        </a>

        @if($isOwner)
            <a href="{{ route('member.stories.edit', $story) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold border border-slate-700 transition">
                <span>✎</span>
                <span>{{ __('pages/stories/index.edit') }}</span>
            </a>
        @endif
    </div>

    @auth
        @if($story->author && (int) auth()->id() !== (int) $story->user_id)
            <x-follow-button type="author" :model="$story->author" />
        @endif
    @endauth

    <div class="bg-[#0f1526] border border-slate-800 rounded-2xl overflow-hidden shadow-md">
        <div class="p-6 space-y-6">
            <div class="flex flex-col md:flex-row gap-6 items-start">
                <div class="w-44 shrink-0 mx-auto md:mx-0">
                    <div class="relative w-44 aspect-[3/4] rounded-xl overflow-hidden border border-slate-700 bg-slate-950">
                        <img src="{{ $coverUrl }}"
                             alt="{{ $story->title }}"
                             loading="lazy"
                             class="w-full h-full object-cover {{ $hasCover ? '' : 'opacity-80' }}">

                        @unless($hasCover)
                            <span class="absolute bottom-2.5 inset-x-2.5 text-center bg-slate-950/85 backdrop-blur-sm border border-slate-800 text-slate-300 text-[10px] font-medium px-2 py-1 rounded-md">
                                {{ __('pages/stories/show.no_cover') }}
                            </span>
                        @endunless
                    </div>
                </div>

                <div class="flex-1 space-y-4">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                        <span class="px-2.5 py-0.5 rounded bg-slate-800 text-slate-200">
                            {{ $story->type === 'novel' ? __('pages/stories/show.novel') : __('pages/stories/show.short_story') }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded bg-slate-800 text-slate-300 uppercase">
                            {{ $story->locale }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded {{ $story->is_completed ? 'bg-emerald-950 text-emerald-300' : 'bg-amber-950 text-amber-300' }}">
                            {{ $story->is_completed ? __('pages/stories/show.completed') : __('pages/stories/show.ongoing') }}
                        </span>
                        @php
                            $catTrans = $story->category?->currentTranslation
                                ?? $story->category?->translations->firstWhere('locale', app()->getLocale());
                            $catSlug = $catTrans?->slug;
                        @endphp

                        @if($catName && $story->category_id && $story->category)
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('stories.categories.show', array_filter(['id' => $story->category_id, 'slug' => $catSlug])) }}"
                                class="px-2.5 py-0.5 rounded bg-indigo-950 text-indigo-300 hover:bg-indigo-900 hover:text-indigo-200 transition">
                                    {{ $catName }}
                                </a>

                                @auth
                                    <x-follow-button type="story_category" :model="$story->category" />
                                @endauth
                            </div>
                        @endif
                    </div>

                    <h1 dir="{{ $storyDir }}" class="text-3xl font-bold text-white">{{ $story->title }}</h1>

                    <div class="text-xs text-slate-400 flex flex-wrap gap-4">
                        <span>{!! __('pages/stories/show.by_author', ['author' => '<strong class="text-slate-200">' . e($story->author?->name ?? __('pages/stories/show.anonymous')) . '</strong>']) !!}</span>
                        <span>{{ __('pages/stories/show.chapters_count', ['count' => $displayChaptersCount]) }}</span>
                        <span>{{ __('pages/stories/show.views_count', ['count' => number_format($story->views)]) }}</span>
                    </div>

                    @if($story->tags->isNotEmpty())
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            @foreach($story->tags as $tag)
                                @php
                                    $tagTrans = $tag->currentTranslation
                                        ?? $tag->translations->firstWhere('locale', app()->getLocale());
                                    $tagName = $tagTrans?->name
                                        ?? $tag->translations->firstWhere('locale', app()->getLocale())?->name
                                        ?? $tag->label;
                                    $tagSlug = $tagTrans?->slug;
                                @endphp
                                <a href="{{ route('stories.tags.show', array_filter(['id' => $tag->id, 'slug' => $tagSlug])) }}"
                                class="inline-flex items-center gap-1 bg-slate-900 text-slate-300 hover:bg-slate-800 hover:text-white px-2.5 py-1 rounded-md text-xs font-medium transition duration-200 border border-slate-800 hover:border-slate-600">
                                    <svg class="w-3 h-3 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581a1.125 1.125 0 001.591 0l7.182-7.182a1.125 1.125 0 000-1.59l-9.581-9.581A2.25 2.25 0 009.568 3z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"></path>
                                    </svg>
                                    <span>{{ $tagName }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if($firstChapter)
                        <div class="pt-2 flex flex-wrap items-center gap-4">
                            <a href="{{ route('stories.chapters.show', ['id' => $story->id, 'slug' => $story->slug, 'chapterNumber' => $firstChapter->chapter_number]) }}"
                               class="inline-flex items-center px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                                {{ __('pages/stories/show.start_reading_chapter', ['number' => $firstChapter->chapter_number]) }}
                            </a>

                            @if(!is_null($storyProgressPercent) && $storyProgressPercent > 0)
                                <span class="text-xs font-semibold {{ $storyProgressPercent >= 100 ? 'text-emerald-400' : 'text-slate-300' }}">
                                    {{ $storyProgressPercent }}%
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div id="storyBody" dir="{{ $storyDir }}" class="pt-5 border-t border-slate-800/80 text-sm text-slate-300 leading-relaxed whitespace-pre-line space-y-4">
                <p>{{ $story->synopsis ?: __('pages/stories/show.no_synopsis') }}</p>
                @if($isSingleChapter && !empty($firstChapter->content))
                    <div class="pt-4 border-t border-slate-800/80 text-base text-slate-200 leading-9">
                        {{ $firstChapter->content }}
                    </div>
                @endif
            </div>
        </div>

        @if(!is_null($storyProgressPercent) && $storyProgressPercent > 0)
            <x-reading-progress-bar
                type="{{ $chaptersCount === 1 ? 'story_chapter' : 'story' }}"
                :model="$chaptersCount === 1 ? $firstChapter : $story"
                :progress="$storyProgressPercent"
                height="4px" />
        @endif
    </div>

    <livewire:comments-section :model="$story" wire:key="comments-story-{{ $story->id }}" />

    {{-- Chapters Table --}}
    @if($chaptersCount > 1)
        <section class="bg-[#0f1526] border border-slate-800 rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between gap-3">
                <h2 class="text-base font-bold text-white">{{ __('pages/stories/show.published_chapters') }}</h2>
                <span class="text-xs text-slate-400">
                    {{ __('pages/stories/show.chapters_count', ['count' => $story->publishedChapters->count()]) }}
                </span>
            </div>

            <div class="divide-y divide-slate-800/80">
                @foreach($story->publishedChapters as $chapter)
                    <a href="{{ route('stories.chapters.show', ['id' => $story->id, 'slug' => $story->slug, 'chapterNumber' => $chapter->chapter_number]) }}"
                       class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-900/50 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="text-xs font-bold text-slate-500 shrink-0">#{{ $chapter->chapter_number }}</span>
                            <span dir="{{ $storyDir }}" class="text-sm font-semibold text-slate-100 truncate">{{ $chapter->title }}</span>
                        </div>
                        <span class="text-xs text-slate-400 shrink-0">{{ __('pages/stories/show.views_count', ['count' => number_format($chapter->views)]) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@php
    $trackType = $firstChapter ? 'story_chapter' : 'story';
    $trackModel = $firstChapter ?? $story;
    $trackInitial = (auth()->check() && method_exists($trackModel, 'readingProgressPercentFor'))
        ? (int) $trackModel->readingProgressPercentFor(auth()->id())
        : 0;
@endphp

@push('scripts')
    <div
        data-reading-tracker
        data-type="{{ $trackType }}"
        data-id="{{ $trackModel->id }}"
        data-initial-progress="{{ $trackInitial }}"
        data-authenticated="{{ auth()->check() ? '1' : '0' }}"
        data-endpoint="{{ route('reading-progress.store') }}"
        data-mode="viewport"
        data-progress-bar-id="storyReadingProgress"
        data-body-id="storyBody">
    </div>

    @vite(['resources/js/components/reading-tracker.js'])
@endpush