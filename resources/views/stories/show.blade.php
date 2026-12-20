@extends('layouts.main')

@section('title', $story->title)

@section('content')
@php
    $catName = $story->category?->currentTranslation?->name
        ?? $story->category?->translations->firstWhere('locale', app()->getLocale())?->name
        ?? $story->category?->label;
    $storyDir = in_array($story->locale, ['ar', 'fa', 'ur'], true) ? 'rtl' : 'ltr';
@endphp

<div class="container mx-auto px-4 py-10 max-w-5xl space-y-8">
    <a href="{{ route('stories.index') }}" class="inline-block text-xs font-semibold text-slate-400 hover:text-white">
        &larr; {{ __('pages/stories/show.back_to_stories') }}
    </a>

    <div class="bg-[#0f1526] border border-slate-800 rounded-2xl p-6 flex flex-col md:flex-row gap-6 items-start">
        <div class="w-44 shrink-0 mx-auto md:mx-0">
            @if($story->hasMedia('cover_imgs'))
                <img src="{{ $story->getFirstMediaUrl('cover_imgs') }}" alt="{{ $story->title }}"
                     class="w-44 aspect-[3/4] object-cover rounded-xl border border-slate-700">
            @else
                <div class="w-44 aspect-[3/4] rounded-xl border border-dashed border-slate-700 bg-slate-900 flex items-center justify-center text-xs text-slate-500">
                    {{ __('pages/stories/show.no_cover') }}
                </div>
            @endif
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

                @if($catName && $story->category_id)
                    <a href="{{ route('stories.categories.show', array_filter(['id' => $story->category_id, 'slug' => $catSlug])) }}"
                    class="px-2.5 py-0.5 rounded bg-indigo-950 text-indigo-300 hover:bg-indigo-900 hover:text-indigo-200 transition">
                        {{ $catName }}
                    </a>
                @endif
            </div>

            <h1 dir="{{ $storyDir }}" class="text-3xl font-bold text-white">{{ $story->title }}</h1>

            <div class="text-xs text-slate-400 flex flex-wrap gap-4">
                <span>{!! __('pages/stories/show.by_author', ['author' => '<strong class="text-slate-200">' . e($story->author?->name ?? __('pages/stories/show.anonymous')) . '</strong>']) !!}</span>
                <span>{{ __('pages/stories/show.chapters_count', ['count' => $story->publishedChapters->count()]) }}</span>
                <span>{{ __('pages/stories/show.views_count', ['count' => number_format($story->views)]) }}</span>
            </div>

            <p dir="{{ $storyDir }}" class="text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                {{ $story->synopsis ?: __('pages/stories/show.no_synopsis') }}
            </p>

            @if($story->tags->isNotEmpty())
                <div class="flex flex-wrap gap-1.5 pt-1">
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
                        class="px-2.5 py-1 rounded-md text-xs bg-slate-900 border border-slate-700 text-slate-300 hover:border-slate-500">
                            #{{ $tagName }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if($firstChapter)
                <div class="pt-2">
                    <a href="{{ route('stories.chapters.show', ['id' => $story->id, 'slug' => $story->slug, 'chapterNumber' => $firstChapter->chapter_number]) }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                        {{ __('pages/stories/show.start_reading_chapter', ['number' => $firstChapter->chapter_number]) }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Chapters Table --}}
    <section class="bg-[#0f1526] border border-slate-800 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-800">
            <h2 class="text-base font-bold text-white">{{ __('pages/stories/show.published_chapters') }}</h2>
        </div>

        <div class="divide-y divide-slate-800/80">
            @forelse($story->publishedChapters as $chapter)
                <a href="{{ route('stories.chapters.show', ['id' => $story->id, 'slug' => $story->slug, 'chapterNumber' => $chapter->chapter_number]) }}"
                   class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-900/50 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-xs font-bold text-slate-500 shrink-0">#{{ $chapter->chapter_number }}</span>
                        <span dir="{{ $storyDir }}" class="text-sm font-semibold text-slate-100 truncate">{{ $chapter->title }}</span>
                    </div>
                    <span class="text-xs text-slate-400 shrink-0">{{ __('pages/stories/show.views_count', ['count' => number_format($chapter->views)]) }}</span>
                </a>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">
                    {{ __('pages/stories/show.no_published_chapters') }}
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection