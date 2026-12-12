@extends('layouts.main')

@section('title', __('pages/search/index.page_title', ['query' => $query]))

@section('content')
<div class="container mx-auto px-4 py-8">

    <!-- الهيدر الموحّد -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 mb-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ __('pages/search/index.heading') }}: <span class="text-red-400">"{{ $query }}"</span>
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ trans_choice('pages/search/index.found_articles', $articles->total(), ['count' => $articles->total()]) }}
            </p>
        </div>

        <div class="shrink-0 self-start sm:self-center">
            <span class="inline-block px-2.5 py-1 bg-slate-900 text-gray-300 text-[11px] rounded-md border border-slate-800">
                {{ $articles->total() }}
            </span>
        </div>
    </div>

    @if($articles->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($articles as $article)
                @php
                    $trans = $article->translations->firstWhere('locale', app()->getLocale())
                        ?? $article->translations->first();

                    $author = $trans?->author ?? $article->author;
                    $authorName = $author?->name ?? __('pages/search/index.anonymous');
                    $authorId = $author?->id;

                    $catTrans = $article->category?->translations->firstWhere('locale', app()->getLocale())
                        ?? $article->category?->translations->first();
                    $catName = $catTrans?->name ?? $article->category?->label;

                    $imageUrl = $article->hasMedia('featured_imgs')
                        ? $article->getFirstMediaUrl('featured_imgs', 'medium')
                        : asset('images/default-article.jpg');
                @endphp

                @if($trans)
                    <article class="group relative bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">

                        <div>
                            <div class="relative h-40 w-full overflow-hidden bg-slate-950">
                                <a href="{{ route('articles.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}" class="block w-full h-full">
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $trans->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 ease-in-out">
                                </a>
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent pointer-events-none"></div>

                                @if($catName)
                                    <span class="absolute top-3 left-3 bg-slate-950/80 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg max-w-[60%] truncate">
                                        {{ $catName }}
                                    </span>
                                @endif

                                <span class="absolute top-3 right-3 bg-slate-950/80 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                                    {{ $trans->created_at->translatedFormat('M j, Y') }}
                                </span>
                            </div>

                            <div class="p-4">
                                <h2 class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                                    <a href="{{ route('articles.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}">
                                        {{ $trans->title }}
                                    </a>
                                </h2>
                                <p class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ Str::limit(strip_tags($trans->description), 120) }}
                                </p>
                            </div>
                        </div>

                        <div class="p-4 pt-3 border-t border-slate-850 flex items-center justify-between text-xs text-slate-400">
                            <span class="truncate max-w-[120px]">
                                ✍️
                                @if($authorId)
                                    <a href="{{ route('authors.show', $authorId) }}" class="hover:text-red-400 transition-colors underline decoration-slate-700 hover:decoration-red-400">
                                        {{ $authorName }}
                                    </a>
                                @else
                                    {{ $authorName }}
                                @endif
                            </span>

                            <a href="{{ route('articles.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}"
                               class="text-red-500 font-semibold flex items-center gap-1 shrink-0">
                                <span>{{ __('pages/search/index.read_more') }}</span>
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endif
            @endforeach
        </div>

        @if($articles->hasPages())
            <div class="mt-10">
                {{ $articles->links() }}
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