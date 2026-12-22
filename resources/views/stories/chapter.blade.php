@extends('layouts.main')

@section('title', __('pages/stories/chapter.page_title', ['chapter' => $chapter->title, 'story' => $story->title]))

@section('content')
@php
    $storyDir = in_array($story->locale, ['ar', 'fa', 'ur'], true) ? 'rtl' : 'ltr';
    $isOwner = auth()->check() && (int) auth()->id() === (int) $story->user_id;
@endphp

<div class="fixed top-0 left-0 right-0 z-50 h-1 bg-transparent pointer-events-none">
    <div id="chapterReadingProgress" class="h-full w-0 bg-red-600 transition-[width] duration-150"></div>
</div>

<div class="container mx-auto px-4 py-10 max-w-4xl space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4 text-xs text-slate-400">
        <a href="{{ route('stories.show', ['id' => $story->id, 'slug' => $story->slug]) }}" class="hover:text-white">
            &larr; {{ __('pages/stories/chapter.back_to_story', ['story' => $story->title]) }}
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @if($isOwner)
                <a href="{{ route('member.stories.edit', $story) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold border border-slate-700 transition">
                    <span>✎</span>
                    <span>{{ __('pages/stories/chapter.edit_story') }}</span>
                </a>
                <a href="{{ route('member.stories.chapters.edit', [$story, $chapter]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold border border-slate-700 transition">
                    <span>{{ __('pages/stories/chapter.edit_chapter') }}</span>
                </a>
            @endif

            <form method="GET" action="" onsubmit="if(this.url.value) window.location=this.url.value; return false;">
                <select name="url" onchange="if(this.value) window.location=this.value;"
                        class="rounded-lg bg-slate-900 border border-slate-700 px-3 py-1.5 text-xs text-slate-200">
                    @foreach($chapters as $ch)
                        <option value="{{ route('stories.chapters.show', ['id' => $story->id, 'slug' => $story->slug, 'chapterNumber' => $ch->chapter_number]) }}"
                                @selected($ch->id === $chapter->id)>
                            {{ __('pages/stories/chapter.chapter_option', ['number' => $ch->chapter_number, 'title' => $ch->title]) }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <article class="bg-[#0f1526] border border-slate-800 rounded-2xl p-6 sm:p-10 space-y-6">
        <header class="border-b border-slate-800 pb-5 space-y-2">
            <div class="text-xs font-semibold uppercase tracking-wider text-red-400">
                {{ __('pages/stories/chapter.chapter_label', ['number' => $chapter->chapter_number]) }}
            </div>
            <h1 dir="{{ $storyDir }}" class="text-2xl sm:text-3xl font-bold text-white">
                {{ $chapter->title }}
            </h1>
            <div class="text-xs text-slate-400">
                {{ __('pages/stories/chapter.by_author', ['author' => $story->author?->name ?? __('pages/stories/chapter.anonymous')]) }} &bull; {{ __('pages/stories/chapter.views_count', ['count' => number_format($chapter->views)]) }}
            </div>
        </header>

        <div id="chapterBody" dir="{{ $storyDir }}" class="text-base sm:text-lg text-slate-200 leading-9 whitespace-pre-line">
            {{ $chapter->content }}
        </div>
    </article>


    <div class="flex items-center justify-between gap-4">
        @if($previousChapter)
            <a href="{{ route('stories.chapters.show', ['id' => $story->id, 'slug' => $story->slug, 'chapterNumber' => $previousChapter->chapter_number]) }}"
               class="px-4 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white transition">
                &larr; {{ __('pages/stories/chapter.previous_chapter') }}
            </a>
        @else
            <span class="px-4 py-2.5 rounded-lg bg-slate-900/50 text-sm text-slate-600 cursor-not-allowed">
                &larr; {{ __('pages/stories/chapter.previous_chapter') }}
            </span>
        @endif

        @if($nextChapter)
            <a href="{{ route('stories.chapters.show', ['id' => $story->id, 'slug' => $story->slug, 'chapterNumber' => $nextChapter->chapter_number]) }}"
               class="px-4 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-sm font-semibold text-white transition">
                {{ __('pages/stories/chapter.next_chapter') }} &rarr;
            </a>
        @else
            <span class="px-4 py-2.5 rounded-lg bg-slate-900/50 text-sm text-slate-600 cursor-not-allowed">
                {{ __('pages/stories/chapter.next_chapter') }} &rarr;
            </span>
        @endif
    </div>

    <livewire:comments-section :model="$chapter" wire:key="comments-chapter-{{ $chapter->id }}" />
</div>


@endsection

@push('scripts')
    @php
        $chapterInitial = (auth()->check() && method_exists($chapter, 'readingProgressPercentFor'))
            ? (int) $chapter->readingProgressPercentFor(auth()->id())
            : 0;
    @endphp

    <div
        data-reading-tracker
        data-type="story_chapter"
        data-id="{{ $chapter->id }}"
        data-initial-progress="{{ $chapterInitial }}"
        data-authenticated="{{ auth()->check() ? '1' : '0' }}"
        data-endpoint="{{ route('reading-progress.store') }}"
        data-mode="article"
        data-progress-bar-id="chapterReadingProgress"
        data-body-id="chapterBody">
    </div>

    @vite(['resources/js/components/reading-tracker.js'])
@endpush