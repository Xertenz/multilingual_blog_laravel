@extends('layouts.main')

@section('title', __('pages/stories/index.page_title'))

@section('content')
<div class="container mx-auto px-4 py-10 max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">{{ __('pages/stories/index.heading') }}</h1>
            <p class="text-sm text-slate-400 mt-1">{{ __('pages/stories/index.subtitle') }}</p>
        </div>

        @auth
            <a href="{{ route('member.stories.create') }}"
               class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                {{ __('pages/stories/index.write_story') }}
            </a>
        @endauth
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('stories.index') }}"
          class="bg-[#0f1526] border border-slate-800 rounded-xl p-4 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="lg:col-span-2">
            <label for="q" class="block text-xs font-semibold text-slate-400 mb-1">{{ __('pages/stories/index.search_label') }}</label>
            <input type="text" id="q" name="q" value="{{ $search }}" placeholder="{{ __('pages/stories/index.search_placeholder') }}"
                   class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-sm text-white focus:border-red-500 focus:outline-none">
        </div>

        <div>
            <label for="type" class="block text-xs font-semibold text-slate-400 mb-1">{{ __('pages/stories/index.type_label') }}</label>
            <select id="type" name="type" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-sm text-white">
                <option value="">{{ __('pages/stories/index.all_types') }}</option>
                <option value="short_story" @selected($type === 'short_story')>{{ __('pages/stories/index.short_story') }}</option>
                <option value="novel" @selected($type === 'novel')>{{ __('pages/stories/index.novel') }}</option>
            </select>
        </div>

        <div>
            <label for="locale" class="block text-xs font-semibold text-slate-400 mb-1">{{ __('pages/stories/index.locale_label') }}</label>
            <select id="locale" name="locale" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-sm text-white">
                <option value="">{{ __('pages/stories/index.all_languages') }}</option>
                @foreach($locales as $code => $props)
                    <option value="{{ $code }}" @selected($locale === $code)>
                        {{ $props['native'] ?? strtoupper($code) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="category" class="block text-xs font-semibold text-slate-400 mb-1">{{ __('pages/stories/index.category_label') }}</label>
            <select id="category" name="category" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-sm text-white">
                <option value="">{{ __('pages/stories/index.all_categories') }}</option>
                @foreach($categories as $category)
                    @php
                        $catName = $category->currentTranslation?->name
                            ?? $category->translations->firstWhere('locale', app()->getLocale())?->name
                            ?? $category->label;
                    @endphp
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                        {{ $catName }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="flex-1 py-2 px-4 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition cursor-pointer">
                {{ __('pages/stories/index.filter') }}
            </button>
            <a href="{{ route('stories.index') }}"
               class="py-2 px-3 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold transition">
                {{ __('pages/stories/index.reset') }}
            </a>
        </div>
    </form>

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
                        <span class="shrink-0">{{ __('pages/stories/index.chapters_short', ['count' => $story->published_chapters_count]) }}</span>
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