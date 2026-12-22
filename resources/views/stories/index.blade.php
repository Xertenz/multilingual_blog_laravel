@extends('layouts.main')

@section('title', __('pages/stories/index.page_title'))

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 mb-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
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

        @auth
            <div class="shrink-0 self-start sm:self-center">
                <a href="{{ route('member.stories.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-semibold transition">
                    {{ __('pages/stories/index.write_story') }}
                </a>
            </div>
        @endauth
    </div>

    {{-- Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($stories as $story)
            @php
                $catName = $story->category?->currentTranslation?->name
                    ?? $story->category?->translations->firstWhere('locale', app()->getLocale())?->name
                    ?? $story->category?->label;
                $isOwner = auth()->check() && (int) auth()->id() === (int) $story->user_id;
            @endphp
            <article class="group bg-[#0f1526] border border-slate-800 rounded-xl overflow-hidden flex flex-col hover:border-slate-600 transition">
                <div class="relative aspect-[3/4] bg-slate-950 overflow-hidden">
                    <a href="{{ route('stories.show', ['id' => $story->id, 'slug' => $story->slug]) }}" class="block w-full h-full">
                        @if($story->hasMedia('cover_imgs'))
                            <img src="{{ $story->getFirstMediaUrl('cover_imgs', 'medium') ?: $story->getFirstMediaUrl('cover_imgs') }}" alt="{{ $story->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center gap-2 p-4 text-center bg-gradient-to-b from-slate-900 to-[#0a0f1f]">
                                <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full bg-red-950/60 text-red-300 border border-red-900/40">
                                    {{ $story->type === 'novel' ? __('pages/stories/index.novel') : __('pages/stories/index.short_story') }}
                                </span>
                                <span class="text-xs text-slate-400">{{ __('pages/stories/index.no_cover') }}</span>
                            </div>
                        @endif
                    </a>

                    @if($isOwner)
                        <a href="{{ route('member.stories.edit', $story) }}"
                        title="{{ __('pages/stories/index.edit') }}"
                        aria-label="{{ __('pages/stories/index.edit') }}"
                        class="absolute top-2.5 end-2.5 z-10 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-950/85 hover:bg-indigo-600 text-white text-[11px] font-semibold border border-slate-700/80 backdrop-blur-sm transition">
                            <span>✎</span>
                            <span>{{ __('pages/stories/index.edit') }}</span>
                        </a>
                    @endif
                </div>

                <x-reading-progress-bar
                    type="story"
                    :model="$story"
                    :progress="$storyProgressMap[$story->id] ?? 0" />

                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2 text-[11px] font-semibold">
                            <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 uppercase">
                                {{ $story->type === 'novel' ? __('pages/stories/index.novel') : __('pages/stories/index.short_story') }}
                            </span>
                            <span class="text-slate-400 uppercase">{{ $story->locale }}</span>
                        </div>

                        <h2 class="text-base font-bold text-white leading-snug line-clamp-1">
                            <a href="{{ route('stories.show', ['id' => $story->id, 'slug' => $story->slug]) }}" class="hover:text-red-400 transition">
                                {{ $story->title }}
                            </a>
                        </h2>

                        @if($story->synopsis)
                            <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                                {{ $story->synopsis }}
                            </p>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-800/80 flex items-center justify-between gap-2 text-xs text-slate-400">
                        <span class="truncate">{{ $story->author?->name ?? __('pages/stories/index.anonymous') }}</span>
                        <span class="shrink-0">
                            {{ __('pages/stories/index.chapters_short', ['count' => max(1, (int) $story->published_chapters_count)]) }}
                        </span>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-[#0f1526] border border-slate-800 rounded-xl p-12 text-center text-slate-400">
                {{ __('pages/stories/index.empty') }}
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $stories->links() }}
    </div>
</div>
@endsection