@extends('layouts.main')

@section('title', __('pages/home/index.page_title'))

@section('meta_tags')
    {{-- @vite(['resources/css/home.css']) --}}
@endsection

@section('content')
@php
    $currentLocale = app()->getLocale();
    $isAuthenticated = auth()->check();
    $readingProgress = $readingProgress ?? [];
    $resolveCaseStatus = function ($model) {
        $raw = $model?->case_status;
        if ($raw instanceof \App\Enums\CaseStatus) {
            return $raw;
        }
        return \App\Enums\CaseStatus::tryFrom((string) ($raw ?? ''));
    };
@endphp

<div class="container mx-auto px-4 py-8 space-y-12">

    {{-- 1️⃣ Hero Section: المقالة البارزة --}}
    @if($featuredArticle)
        @php
            $featuredTrans = $featuredArticle->translations->firstWhere('locale', $currentLocale)
                ?? $featuredArticle->translations->first();
            $featuredCatTrans = $featuredArticle->category?->translations->firstWhere('locale', $currentLocale)
                ?? $featuredArticle->category?->translations->first();
            $featuredCaseStatus = $resolveCaseStatus($featuredArticle);
            $featuredProgress = (int) ($readingProgress[$featuredArticle->id] ?? 0);
        @endphp

        @if($featuredTrans)
            <section class="bg-[#0f1526] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center p-5 md:p-8">

                    <div class="lg:col-span-7 overflow-hidden rounded-xl h-64 sm:h-80 md:h-[380px] bg-slate-950 border border-slate-800/80 relative [&_img]:!h-full [&_img]:!w-full [&_img]:!object-cover [&_picture]:!h-full [&_picture]:!w-full">
                        @if($featuredArticle->hasMedia('featured_imgs'))
                            {{ $featuredArticle->getFirstMedia('featured_imgs')->img('', [
                                'class' => 'transform hover:scale-105 transition-transform duration-500',
                                'alt'   => $featuredTrans->title,
                            ]) }}
                        @else
                            <img src="{{ asset('images/default-category.jpg') }}"
                                 alt="{{ $featuredTrans->title }}"
                                 class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-500">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526]/70 via-transparent to-transparent pointer-events-none"></div>
                    </div>

                    <div class="lg:col-span-5 flex flex-col justify-center space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            @if($featuredArticle->category && $featuredCatTrans)
                                <a href="{{ route('article-categories.show', ['id' => $featuredCatTrans->id, 'slug' => $featuredCatTrans->slug]) }}"
                                   class="px-3 py-1 text-xs font-semibold text-red-400 bg-red-600/10 border border-red-600/30 rounded-lg hover:bg-red-600/20 transition-colors">
                                    🔥 {{ $featuredCatTrans->name ?? $featuredArticle->category->label }}
                                </a>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold text-red-400 bg-red-600/10 border border-red-600/30 rounded-lg">
                                    🔥 {{ __('pages/home/index.featured') }}
                                </span>
                            @endif

                            @if($featuredCaseStatus)
                                <a href="{{ route('cases.status', ['status' => $featuredCaseStatus->value]) }}"
                                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold border transition hover:brightness-110 {{ $featuredCaseStatus->badgeClasses() }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    <span>{{ $featuredCaseStatus->label() }}</span>
                                </a>
                            @endif

                            <span class="text-xs text-gray-400">
                                {{ $featuredTrans->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-white leading-snug hover:text-red-400 transition-colors">
                            <a href="{{ route('articles.show', ['id' => $featuredTrans->id, 'slug' => $featuredTrans->slug]) }}">
                                {{ $featuredTrans->title }}
                            </a>
                        </h1>

                        <p class="text-gray-400 text-xs md:text-sm line-clamp-3 leading-relaxed">
                            {{ Str::limit(strip_tags($featuredTrans->meta_description ?? $featuredTrans->description), 170) }}
                        </p>

                        @if($featuredProgress > 0 || !$isAuthenticated)
                            <div
                                data-reading-progress-bar
                                data-type="article"
                                data-id="{{ $featuredArticle->id }}"
                                data-initial="{{ $featuredProgress }}"
                                class="space-y-1 {{ $featuredProgress > 0 ? '' : 'hidden' }}">
                                <div class="flex items-center justify-between text-[11px] text-slate-400">
                                    <span>{{ __('pages/home/index.reading_progress') }}</span>
                                    <span data-reading-progress-label>{{ $featuredProgress }}%</span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-800/90 rounded-full overflow-hidden">
                                    <div data-reading-progress-fill
                                         class="h-full bg-red-600 transition-all duration-300"
                                         style="width: {{ $featuredProgress }}%"></div>
                                </div>
                            </div>
                        @endif

                        <div class="pt-2 flex items-center justify-between gap-4">
                            <a href="{{ route('articles.show', ['id' => $featuredTrans->id, 'slug' => $featuredTrans->slug]) }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold text-xs md:text-sm rounded-xl transition-all shadow-md shadow-red-600/20">
                                <span>{{ __('pages/home/index.read_article') }}</span>
                                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>

                            <span class="text-xs text-slate-400 truncate">
                                {{ $featuredTrans->author->name ?? $featuredArticle->author->name ?? __('pages/home/index.anonymous') }}
                            </span>
                        </div>
                    </div>

                </div>
            </section>
        @endif
    @endif

    {{-- 2️⃣ Body Grid: أحدث المقالات + الشريط الجانبي --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <main class="lg:col-span-8 space-y-6">
            <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-3.5 flex items-center justify-between gap-3">
                <h2 class="text-lg md:text-xl font-bold text-white flex items-center gap-2">
                    <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                    <span>{{ __('pages/home/index.latest_articles') }}</span>
                </h2>

                <a href="{{ route('article-categories.index') }}"
                   class="text-xs font-semibold text-red-400 hover:text-red-300 transition shrink-0">
                    {{ __('pages/home/index.all_categories') }} &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($articles as $article)
                    @php
                        $trans = $article->translations->firstWhere('locale', $currentLocale)
                            ?? $article->translations->first();
                        $catTrans = $article->category?->translations->firstWhere('locale', $currentLocale)
                            ?? $article->category?->translations->first();
                        $excerpt = $trans?->meta_description ?? $trans?->description ?? '';
                        $cardCaseStatus = $resolveCaseStatus($article);
                        $cardProgress = (int) ($readingProgress[$article->id] ?? 0);
                    @endphp

                    @if($trans)
                        <article class="group relative bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <div class="relative h-44 w-full overflow-hidden bg-slate-950 [&_img]:!h-full [&_img]:!w-full [&_img]:!object-cover [&_picture]:!h-full [&_picture]:!w-full">
                                    <a href="{{ route('articles.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}" class="block w-full h-full">
                                        @if($article->hasMedia('featured_imgs'))
                                            {{ $article->getFirstMedia('featured_imgs')->img('', [
                                                'class' => 'w-full h-full object-cover opacity-85 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500',
                                                'alt'   => $trans->title,
                                            ]) }}
                                        @else
                                            <img src="{{ asset('images/default-article.jpg') }}"
                                                 alt="{{ $trans->title }}"
                                                 loading="lazy"
                                                 class="w-full h-full object-cover opacity-85 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500">
                                        @endif
                                    </a>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent pointer-events-none"></div>

                                    @if($article->category && $catTrans)
                                        <a href="{{ route('article-categories.show', ['id' => $catTrans->id, 'slug' => $catTrans->slug]) }}"
                                           class="absolute top-3 left-3 rtl:left-auto rtl:right-3 px-2.5 py-1 text-[10px] text-gray-200 bg-slate-950/85 hover:bg-red-600 hover:text-white backdrop-blur-md rounded-lg border border-slate-800 transition-colors z-10 max-w-[55%] truncate">
                                            {{ $catTrans->name ?? $article->category->label }}
                                        </a>
                                    @endif

                                    <div class="absolute top-3 right-3 rtl:right-auto rtl:left-3 z-10 flex items-center gap-1.5">
                                        @if($cardCaseStatus)
                                            <a href="{{ route('cases.status', ['status' => $cardCaseStatus->value]) }}"
                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold border backdrop-blur-md transition hover:brightness-110 {{ $cardCaseStatus->badgeClasses() }}">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                <span>{{ $cardCaseStatus->label() }}</span>
                                            </a>
                                        @endif

                                        <span class="px-2.5 py-1 text-[10px] text-gray-300 bg-slate-950/85 backdrop-blur-md rounded-lg border border-slate-800">
                                            {{ $trans->created_at->translatedFormat('M j, Y') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="p-4">
                                    <h3 class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                                        <a href="{{ route('articles.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}">
                                            {{ $trans->title }}
                                        </a>
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                                        {{ $excerpt ? Str::limit(strip_tags($excerpt), 120) : __('pages/home/index.no_description') }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-4 pt-3 border-t border-slate-800/70 space-y-2.5">
                                @if($cardProgress > 0 || !$isAuthenticated)
                                    <div
                                        data-reading-progress-bar
                                        data-type="article"
                                        data-id="{{ $article->id }}"
                                        data-initial="{{ $cardProgress }}"
                                        class="space-y-1 {{ $cardProgress > 0 ? '' : 'hidden' }}">
                                        <div class="flex items-center justify-between text-[10px] text-slate-400">
                                            <span>{{ __('pages/home/index.reading_progress') }}</span>
                                            <span data-reading-progress-label>{{ $cardProgress }}%</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-800/90 rounded-full overflow-hidden">
                                            <div data-reading-progress-fill
                                                 class="h-full bg-red-600 transition-all duration-300"
                                                 style="width: {{ $cardProgress }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between text-xs text-slate-400">
                                    <span class="truncate max-w-[140px]">
                                        ✍️ {{ $trans->author->name ?? $article->author->name ?? __('pages/home/index.anonymous') }}
                                    </span>

                                    <a href="{{ route('articles.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}"
                                       class="text-red-500 font-semibold flex items-center gap-1 shrink-0 group-hover:translate-x-0.5 transition-transform">
                                        <span>{{ __('pages/home/index.read_more') }}</span>
                                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endif
                @empty
                    <div class="col-span-full py-12 text-center bg-[#0f1526] border border-slate-800 rounded-xl">
                        <p class="text-sm text-gray-400">{{ __('pages/home/index.no_articles_found') }}</p>
                    </div>
                @endforelse
            </div>
        </main>

        {{-- 3️⃣ Sidebar --}}
        <aside class="lg:col-span-4 space-y-6">

            <div class="bg-[#0f1526] border border-slate-800 rounded-xl p-5 shadow-md">
                <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <span class="w-2 h-2 bg-red-600 rounded-sm"></span>
                        <span>{{ __('pages/home/index.categories') }}</span>
                    </h3>
                    <a href="{{ route('article-categories.index') }}" class="text-xs text-red-400 hover:underline">
                        {{ __('pages/home/index.all') }}
                    </a>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $category)
                        @php
                            $catTrans = $category->translations->firstWhere('locale', $currentLocale)
                                ?? $category->translations->first();
                        @endphp

                        @if($catTrans)
                            <a href="{{ route('article-categories.show', ['id' => $catTrans->id, 'slug' => $catTrans->slug]) }}"
                               class="px-3 py-1.5 text-xs font-medium bg-slate-900 hover:bg-red-600/15 hover:border-red-600/50 text-gray-300 hover:text-red-400 border border-slate-800 rounded-lg transition-all flex items-center gap-1.5">
                                <span>{{ $catTrans->name ?? $category->label }}</span>
                                <span class="text-[10px] text-slate-400">({{ $category->published_articles_count ?? 0 }})</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="bg-[#0f1526] border border-slate-800 rounded-xl p-5 shadow-md space-y-2.5">
                <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3 mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 bg-red-600 rounded-sm"></span>
                    <span>{{ __('pages/home/index.explore_archives') }}</span>
                </h3>

                <a href="{{ route('media-summaries.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800/90 border border-slate-800 text-xs font-semibold text-gray-200 transition">
                    <span>🎬 {{ __('pages/home/index.media_summaries') }}</span>
                    <span class="text-red-400">&rarr;</span>
                </a>

                <a href="{{ route('books.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800/90 border border-slate-800 text-xs font-semibold text-gray-200 transition">
                    <span>📖 {{ __('pages/home/index.books') }}</span>
                    <span class="text-red-400">&rarr;</span>
                </a>

                <a href="{{ route('games.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800/90 border border-slate-800 text-xs font-semibold text-gray-200 transition">
                    <span>🎮 {{ __('pages/home/index.games') }}</span>
                    <span class="text-red-400">&rarr;</span>
                </a>
            </div>

            <div class="bg-[#0f1526] border border-slate-800 rounded-xl p-5 shadow-md">
                <h3 class="text-base font-bold text-white mb-1.5 flex items-center gap-2">
                    <span class="w-2 h-2 bg-red-600 rounded-sm"></span>
                    <span>{{ __('pages/home/index.newsletter_title') }}</span>
                </h3>
                <p class="text-xs text-gray-400 mb-4 leading-relaxed">{{ __('pages/home/index.newsletter_desc') }}</p>
                <form action="#" method="POST" class="space-y-3">
                    @csrf
                    <input type="email" name="email" required
                           placeholder="{{ __('pages/home/index.newsletter_email_placeholder') }}"
                           class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:outline-none focus:border-red-500">
                    <button type="submit"
                            class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold text-xs rounded-lg transition-colors">
                        {{ __('pages/home/index.newsletter_subscribe') }}
                    </button>
                </form>
            </div>

        </aside>

    </div>

</div>
@endsection

@push('scripts')
@unless($isAuthenticated)
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-reading-progress-bar]').forEach(function (bar) {
        const type = bar.dataset.type;
        const id = bar.dataset.id;
        if (!type || !id) return;

        let localPercent = 0;
        try {
            const raw = Number(localStorage.getItem(`reading_progress:${type}:${id}`) || 0);
            if (!Number.isNaN(raw)) {
                localPercent = Math.max(0, Math.min(100, Math.round(raw)));
            }
        } catch (e) {}

        if (localPercent > 0) {
            bar.classList.remove('hidden');
            const fill = bar.querySelector('[data-reading-progress-fill]');
            const label = bar.querySelector('[data-reading-progress-label]');
            if (fill) fill.style.width = localPercent + '%';
            if (label) label.textContent = localPercent + '%';
        }
    });
});
</script>
@endunless
@endpush