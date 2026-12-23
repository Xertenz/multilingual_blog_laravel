@extends('layouts.main')

@php
    $sectionTabs = [
        'all'       => __('pages/search/index.all_sections') ?? 'الكل',
        'articles'  => __('components/navbar.articles'),
        'books'     => __('components/navbar.books'),
        'games'     => __('components/navbar.games'),
        'media'     => __('components/navbar.media_summaries'),
        'community' => __('components/navbar.community'),
        'stories'   => __('components/navbar.stories'),
    ];

    $displayItems = $section === 'all' ? $items : $results->getCollection();
    $displayTotal = $section === 'all' ? $totalCount : $results->total();
@endphp

@section('title', __('pages/search/index.page_title', ['query' => $query]))

@section('content')
<div class="container mx-auto px-4 py-8 space-y-6">

    <!-- الهيدر الموحّد -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ __('pages/search/index.heading') }}: <span class="text-red-400">"{{ $query }}"</span>
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ trans_choice('pages/search/index.found_articles', $displayTotal, ['count' => $displayTotal]) }}
            </p>
        </div>

        <div class="shrink-0 self-start sm:self-center">
            <span class="inline-block px-2.5 py-1 bg-slate-900 text-gray-300 text-[11px] rounded-md border border-slate-800">
                {{ $displayTotal }}
            </span>
        </div>
    </div>

    <!-- تبويبات الأقسام -->
    <div class="flex flex-wrap items-center gap-2">
        @foreach($sectionTabs as $key => $label)
            @php
                $isActive = $section === $key;
                $tabCount = $key === 'all' ? $totalCount : ($counts[$key] ?? 0);
                $url = route('search', array_filter([
                    'q' => $query !== '' ? $query : null,
                    'section' => $key === 'all' ? null : $key,
                ]));
            @endphp
            <a href="{{ $url }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $isActive ? 'bg-red-600/20 border-red-600/60 text-red-300 font-semibold' : 'bg-[#0f1526] border-slate-800 text-gray-300 hover:border-slate-700 hover:text-white' }}">
                <span>{{ $label }}</span>
                <span class="px-1.5 py-0.5 text-[10px] rounded bg-slate-900/90 text-gray-400">{{ $tabCount }}</span>
            </a>
        @endforeach
    </div>

    @if($displayItems->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($displayItems as $item)
                @php
                    $itemDir = in_array($item->locale, ['ar', 'fa', 'ur'], true) ? 'rtl' : 'ltr';
                @endphp
                <article class="group relative bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="relative h-40 w-full overflow-hidden bg-slate-950">
                            <a href="{{ $item->url }}" class="block w-full h-full">
                                <img src="{{ $item->image }}"
                                     alt="{{ $item->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 ease-in-out">
                            </a>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent pointer-events-none"></div>

                            <span class="absolute top-3 left-3 bg-slate-950/85 backdrop-blur-md border border-slate-800 text-red-300 text-[10px] font-semibold px-2.5 py-1 rounded-lg max-w-[60%] truncate">
                                {{ $item->sectionLabel }}
                            </span>

                            @if($item->date)
                                <span class="absolute top-3 right-3 bg-slate-950/85 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                                    {{ $item->date->translatedFormat('M j, Y') }}
                                </span>
                            @endif
                        </div>

                        <div class="p-4">
                            <h2 dir="{{ $itemDir }}" class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                                <a href="{{ $item->url }}">{{ $item->title }}</a>
                            </h2>
                            @if($item->excerpt !== '')
                                <p dir="{{ $itemDir }}" class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ $item->excerpt }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="p-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
                        <span class="truncate max-w-[140px]">
                            ✍️ {{ $item->authorName ?? __('pages/search/index.anonymous') }}
                        </span>

                        <a href="{{ $item->url }}"
                           class="text-red-500 font-semibold flex items-center gap-1 shrink-0">
                            <span>{{ __('pages/search/index.read_more') }}</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($results && $results->hasPages())
            <div class="mt-10">
                {{ $results->links() }}
            </div>
        @endif
    @else
        <div class="bg-[#0f1526] border border-slate-800 rounded-xl p-12 text-center max-w-lg mx-auto my-8">
            <div class="w-16 h-16 bg-slate-800 text-slate-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-2">{{ __('pages/search/index.no_results_title') }}</h3>
            <p class="text-slate-400 text-xs leading-relaxed">{{ __('pages/search/index.no_results_description') }}</p>
        </div>
    @endif

</div>
@endsection