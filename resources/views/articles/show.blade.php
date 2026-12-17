@extends('layouts.main')
@section('title', $article_trans->meta_title ?? $article_trans->title)

@section('meta_tags')
    @php
        $metaDesc = $article_trans->meta_description ?? Str::limit(strip_tags($article_trans->description), 160);
    @endphp
    <meta name="description" content="{{ $metaDesc }}">
    <meta property="og:title" content="{{ $article_trans->meta_title ?? $article_trans->title }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ $article_trans->locale ?? 'en' }}">
    <meta property="og:site_name" content="{{ config('app.name', 'Shadow Files') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $article_trans->meta_title ?? $article_trans->title }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">

    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    @if($article_trans->article->translations ?? false)
        @foreach($article_trans->article->translations as $translation)
            <link rel="alternate"
                hreflang="{{ $translation->locale }}"
                href="{{ route('articles.show', ['slug' => $translation->slug, 'id' => $translation->id]) }}">
        @endforeach
    @endif

    @vite(['resources/css/article-show.css'])
@endsection

@push('styles')
<style>
    .article-body h1,
    .article-body h2,
    .article-body h3,
    .article-body h4,
    .article-body h5,
    .article-body h6 {
        text-transform: capitalize;
    }

    /* طابع داكن للخرائط المضمنة داخل المقال */
    [data-inline-location-map] {
        background-color: #090d16;
        border: 1px solid #1e293b;
        border-radius: 0.75rem;
        overflow: hidden;
    }

    [data-inline-location-map] .leaflet-control-attribution {
        background: rgba(15, 21, 38, 0.85) !important;
        color: #94a3b8 !important;
        font-size: 10px;
    }

    [data-inline-location-map] .leaflet-control-attribution a {
        color: #f87171 !important;
    }

    [data-inline-location-map] .leaflet-control-zoom a {
        background-color: #0f1526 !important;
        color: #e2e8f0 !important;
        border-color: #1e293b !important;
    }

    [data-inline-location-map] .leaflet-control-zoom a:hover {
        background-color: #1e293b !important;
        color: #ffffff !important;
    }

    [data-inline-location-map] .leaflet-popup-content-wrapper,
    [data-inline-location-map] .leaflet-popup-tip {
        background-color: #0f1526 !important;
        color: #f1f5f9 !important;
        border: 1px solid #1e293b;
    }
</style>
@endpush

@section('content')

    <div class="reading-progress" id="readingProgress"></div>

    <div class="container mx-auto px-4 py-8 max-w-3xl">

        @php
            $caseStatus = $article_trans->article?->case_status instanceof \App\Enums\CaseStatus
                ? $article_trans->article->case_status
                : \App\Enums\CaseStatus::tryFrom((string) ($article_trans->article?->case_status ?? ''));
            $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($article_trans->description)) / 200));
        @endphp
        <!-- رأس المقالة -->
        <header class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-5 mb-6 shadow-md">
            @if($caseStatus)
                <div class="mb-3.5 flex items-center justify-between gap-3 flex-wrap">
                    <a href="{{ route('cases.status', ['status' => $caseStatus->value]) }}"
                    title="{{ __('pages/articles/show.browse_status_cases', ['status' => $caseStatus->label()]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border tracking-wide hover:brightness-110 transition {{ $caseStatus->badgeClasses() }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        <span>{{ $caseStatus->label() }}</span>
                    </a>

                    <a href="{{ route('cases.status', ['status' => $caseStatus->value]) }}"
                    class="text-[11px] font-medium text-slate-400 hover:text-red-400 transition">
                        {{ __('pages/articles/show.view_all_status_cases', ['status' => $caseStatus->label()]) }} &rarr;
                    </a>
                </div>
            @endif

            <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white mb-4 leading-tight capitalize">
                {{ $article_trans->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-gray-400 text-xs pb-4 border-b border-slate-800">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-red-600 rtl:ml-1.5 rtl:mr-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                    <a href="{{ route('authors.show', ['id' => $article_trans->user_id, 'tab' => 'articles']) }}" class="hover:text-red-400 transition font-semibold">
                        {{ $article_trans->author->name ?? __('pages/articles/show.default_author') }}
                    </a>
                </div>

                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-red-600 rtl:ml-1.5 rtl:mr-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ $article_trans->created_at->translatedFormat('F j, Y') }}</span>
                </div>

                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-red-600 rtl:ml-1.5 rtl:mr-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ __('pages/articles/show.min_read', ['minutes' => $readMinutes]) }}</span>
                </div>
            </div>

            <div class="flex items-center flex-wrap gap-2 pt-4">
                @if(isset($article_trans) && $article_trans->article)
                    <x-save-button
                        type="article"
                        :model="$article_trans->article"
                        :saved-text="__('pages/articles/show.saved')"
                        :save-text="__('pages/articles/show.save')"
                    />
                @endif

                @auth
                    @if($article_trans->article && $article_trans->article->author && auth()->id() !== $article_trans->article->author->id)
                        <x-follow-button type="author" :model="$article_trans->article->author" />
                    @endif
                @endauth
            </div>
        </header>

        <!-- محتوى المقال الرئيسي -->
        <article id="articleBody" class="article-body first-letter:uppercase article-description text-gray-200 leading-relaxed mb-8">
            @if($article_trans->article)
                {!! \App\Support\ArticleContentRenderer::render($article_trans->description, $article_trans->article, $currentLocale ?? app()->getLocale()) !!}
            @else
                {!! $article_trans->description !!}
            @endif
        </article>

        <!-- Timeline of Events -->
        @if($article_trans->article && $article_trans->article->timelines->isNotEmpty())
            @php
                $timelineLocale = $currentLocale ?? app()->getLocale();
                $visibleEvents = $article_trans->article->timelines
                    ->map(function ($event) use ($timelineLocale) {
                        return [
                            'event' => $event,
                            'trans' => $event->getLocalizedTranslation($timelineLocale),
                            'time'  => $event->displayTime($timelineLocale),
                        ];
                    })
                    ->filter(fn ($item) => !is_null($item['trans']));
            @endphp

            @if($visibleEvents->isNotEmpty())
                <section id="articleTimeline" class="mt-8 bg-[#0f1526] border border-slate-800 rounded-xl p-6 space-y-6 shadow-md">
                    <div class="flex items-center justify-between border-b border-slate-800/80 pb-3">
                        <h2 class="text-base sm:text-lg font-bold text-white flex items-center gap-2.5">
                            <span class="w-2 h-2 bg-red-600 rounded-sm"></span>
                            <span>{{ __('pages/articles/show.timeline') }}</span>
                        </h2>
                        <span class="text-xs text-slate-400">
                            {{ $visibleEvents->count() }}
                        </span>
                    </div>

                    <div class="relative border-s border-slate-700/80 ms-3 space-y-6">
                        @foreach($visibleEvents as $item)
                            @php
                                $eventTrans = $item['trans'];
                                $timeDisplay = $item['time'];
                            @endphp
                            <div class="ms-6 relative">
                                <span class="absolute -start-[31px] top-1.5 w-3 h-3 rounded-full bg-red-600 ring-4 ring-[#0f1526]"></span>

                                @if($timeDisplay)
                                    <div class="inline-block text-xs text-red-400 bg-red-950/40 border border-red-900/40 px-2.5 py-0.5 rounded-md font-semibold mb-1.5">
                                        {{ $timeDisplay }}
                                    </div>
                                @endif

                                <h3 class="text-base font-bold text-white leading-snug">
                                    {{ $eventTrans->title }}
                                </h3>

                                @if(!empty($eventTrans->description))
                                    <p class="text-sm text-gray-300 mt-1.5 leading-relaxed">
                                        {{ $eventTrans->description }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endif

        <!-- أدوات التفاعل والبيانات السفلية -->
        <div class="mt-12 bg-[#0f1526] border border-slate-800 rounded-xl p-6 space-y-6">

            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-800/60">

                @if($article_trans->article)
                    <x-reaction-buttons :model="$article_trans->article" type="article" />
                @endif

                <!-- قسم فئة المقال -->
                <div class="flex items-center flex-wrap gap-2">
                    <span class="text-gray-500 text-xs font-medium">{{ __('pages/articles/show.more_in') }}</span>
                    @php
                        $current_locale = app()->getLocale();
                        $category = $article_trans->article->category;
                        $category_translation = $category?->translations->where('locale', $current_locale)->first();
                        $categoryName = $category_translation ? $category_translation->name : ($category->label ?? '');
                    @endphp

                    @if($category && $category_translation)
                        <div class="inline-flex items-center bg-slate-900/80 rounded-xl p-1.5 border border-slate-800 gap-2">
                            <a href="{{ route('article-categories.show', ['id' => $category_translation->id, 'slug' => $category_translation->slug]) }}"
                                class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold text-red-400 hover:text-red-300 hover:bg-slate-800/80 rounded-lg transition duration-200">
                                <span>{{ $categoryName }}</span>
                            </a>

                            @auth
                                <span class="text-slate-700">|</span>
                                <x-follow-button
                                    type="article_category"
                                    :model="$category"
                                    :follow-text="__('pages/articles/show.follow_category')"
                                    :following-text="__('pages/articles/show.following')" />
                            @endauth
                        </div>
                    @endif
                </div>
            </div>

            <!-- الكلمات الدلالية -->
            @if($article_trans->article->tags->isNotEmpty())
                @php
                    $tagsLocale = $currentLocale ?? app()->getLocale();
                @endphp
                <div class="flex items-center flex-wrap gap-2 pt-2">
                    <span class="text-slate-500 text-xs font-semibold mr-2 rtl:ml-2">{{ __('pages/articles/show.tags') }}:</span>

                    @foreach($article_trans->article->tags as $tag)
                        @php
                            $tag_translation = $tag->translations->firstWhere('locale', $tagsLocale);
                            $tagName = $tag_translation ? $tag_translation->name : $tag->label;
                        @endphp

                        @if ($tag_translation)
                            <a href="{{ route('article-tags.show', ['id' => $tag_translation->id, 'slug' => $tag_translation->slug]) }}"
                            class="flex items-center gap-1 bg-slate-900 text-slate-300 hover:bg-slate-800 hover:text-white px-2.5 py-1 rounded-md text-xs font-medium transition duration-200 border border-slate-800">
                                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581a1.125 1.125 0 001.591 0l7.182-7.182a1.125 1.125 0 000-1.59l-9.581-9.581A2.25 2.25 0 009.568 3z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"></path>
                                </svg>
                                <span>{{ $tagName }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <!-- أزرار المشاركة والتنقل -->
        <div class="mt-6 bg-[#0f1526] border border-slate-800 rounded-xl p-4">
            <div class="flex flex-wrap items-center justify-between gap-4">

                <div class="flex items-center flex-wrap gap-2">
                    <span class="text-gray-500 text-xs font-medium">{{ __('pages/articles/show.share') }}</span>
                    <button onclick="shareOnTwitter()" class="px-2.5 py-1 text-xs rounded bg-slate-900 text-gray-400 hover:bg-slate-800 hover:text-white transition border border-slate-800">{{ __('pages/articles/show.twitter') }}</button>
                    <button onclick="shareOnFacebook()" class="px-2.5 py-1 text-xs rounded bg-slate-900 text-gray-400 hover:bg-slate-800 hover:text-white transition border border-slate-800">{{ __('pages/articles/show.facebook') }}</button>
                    <button onclick="copyLink()" class="px-2.5 py-1 text-xs rounded bg-slate-900 text-gray-400 hover:bg-slate-800 hover:text-white transition border border-slate-800">{{ __('pages/articles/show.copy_link') }}</button>
                </div>

                <div class="flex items-center flex-wrap gap-2.5 text-xs font-semibold">
                    @if($previousArticle ?? false)
                        <a href="{{ route('articles.show', ['id' => $previousArticle->id, 'slug' => $previousArticle->slug]) }}"
                           title="{{ $previousArticle->title }}"
                           class="group inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-900/90 hover:bg-slate-800 text-gray-300 hover:text-white border border-slate-800 hover:border-red-600/50 transition max-w-[210px]">
                            <svg class="w-4 h-4 shrink-0 text-red-500 rtl:rotate-180 transform group-hover:-translate-x-0.5 rtl:group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span class="truncate">{{ __('pages/articles/show.previous_case') }}</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-900/40 text-slate-600 border border-slate-800/60 cursor-not-allowed">
                            <svg class="w-4 h-4 shrink-0 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>{{ __('pages/articles/show.previous_case') }}</span>
                        </span>
                    @endif

                    @if($nextArticle ?? false)
                        <a href="{{ route('articles.show', ['id' => $nextArticle->id, 'slug' => $nextArticle->slug]) }}"
                           title="{{ $nextArticle->title }}"
                           class="group inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-900/90 hover:bg-slate-800 text-gray-300 hover:text-white border border-slate-800 hover:border-red-600/50 transition max-w-[210px]">
                            <span class="truncate">{{ __('pages/articles/show.next_case') }}</span>
                            <svg class="w-4 h-4 shrink-0 text-red-500 rtl:rotate-180 transform group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-900/40 text-slate-600 border border-slate-800/60 cursor-not-allowed">
                            <span>{{ __('pages/articles/show.next_case') }}</span>
                            <svg class="w-4 h-4 shrink-0 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- مقالات ذات صلة في نفس الفئة -->
        @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
            <section class="mt-8 bg-[#0f1526] border border-slate-800 rounded-xl p-6">
                <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-800/70">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 bg-red-600 rounded-sm"></span>
                        <span>{{ __('pages/articles/show.related_articles') }}</span>
                    </h2>

                    @php
                        $currentLocale = app()->getLocale();
                        $catTrans = $article_trans->article->category?->translations
                            ->where('locale', $currentLocale)
                            ->first()
                            ?? $article_trans->article->category?->translations->first();
                    @endphp

                    @if($catTrans)
                        <a href="{{ route('article-categories.show', ['id' => $catTrans->id, 'slug' => $catTrans->slug]) }}"
                        class="text-xs font-semibold text-red-400 hover:text-red-300 transition">
                            {{ __('pages/articles/show.view_all_in', ['category' => $catTrans->name]) }} &rarr;
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($relatedArticles as $relTrans)
                        @php
                            $thumb = $relTrans->article?->getFirstMedia('featured_imgs')
                                ?? $relTrans->article?->getFirstMedia('content_imgs');
                            $thumbUrl = $thumb ? $thumb->getUrl('medium') : null;
                        @endphp

                        <a href="{{ route('articles.show', ['id' => $relTrans->id, 'slug' => $relTrans->slug]) }}"
                        class="group flex items-center gap-3 p-3 rounded-xl bg-slate-900/70 hover:bg-slate-900 border border-slate-800 hover:border-red-600/50 transition">
                            @if($thumbUrl)
                                <img src="{{ $thumbUrl }}"
                                    alt="{{ $relTrans->title }}"
                                    loading="lazy"
                                    class="w-16 h-16 rounded-lg object-cover shrink-0 border border-slate-800">
                            @else
                                <div class="w-16 h-16 rounded-lg bg-slate-800 flex items-center justify-center text-[10px] text-slate-500 shrink-0">
                                    {{ __('pages/articles/show.no_image') }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-gray-200 group-hover:text-red-400 transition line-clamp-2">
                                    {{ $relTrans->title }}
                                </h3>
                                <p class="text-[11px] text-slate-400 mt-1 truncate">
                                    {{ $relTrans->author->name ?? __('pages/articles/show.default_author') }} • {{ $relTrans->created_at->translatedFormat('M j, Y') }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- قسم التعليقات -->
        <livewire:comments-section :model="$article_trans->article" />

    </div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    window.addEventListener('scroll', function() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        document.getElementById('readingProgress').style.width = scrolled + '%';
    });

    function shareOnTwitter() {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent(@json($article_trans->title));
        window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank');
    }

    function shareOnFacebook() {
        const url = encodeURIComponent(window.location.href);
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
    }

    function copyLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            if (typeof window.showToast === 'function') {
                window.showToast({
                    icon: 'success',
                    title: @json(__('pages/articles/show.copied_title')),
                    text: @json(__('pages/articles/show.copied_text')),
                });
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        if (window.location.hash) {
            let targetElement = document.querySelector(window.location.hash);

            setTimeout(() => {
                targetElement = document.querySelector(window.location.hash);
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    targetElement.classList.add('ring-2', 'ring-red-500', 'transition', 'duration-500');
                    setTimeout(() => {
                        targetElement.classList.remove('ring-2', 'ring-red-500');
                    }, 2500);
                }
            }, 400);
        }

        if (typeof L === 'undefined') {
            console.warn('Leaflet is not loaded on this page.');
            return;
        }

        document.querySelectorAll('[data-inline-location-map]').forEach(function (el) {
            if (el.dataset.initialized === '1') return;
            el.dataset.initialized = '1';

            var mapId = el.dataset.mapId;
            var lat = parseFloat(el.dataset.lat);
            var lng = parseFloat(el.dataset.lng);
            var title = el.dataset.title || '';
            var zoom = parseInt(el.dataset.zoom, 10);
            if (isNaN(zoom)) {
                zoom = 5;
            }

            if (!mapId || isNaN(lat) || isNaN(lng)) return;

            var inlineMap = L.map(mapId, {
                scrollWheelZoom: true,
                dragging: true,
                touchZoom: true,
                doubleClickZoom: true,
                boxZoom: true,
                zoomControl: true
            }).setView([lat, lng], zoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(inlineMap);

            var marker = L.marker([lat, lng]).addTo(inlineMap);
            if (title) {
                marker.bindPopup('<strong>' + title + '</strong>');
            }

            setTimeout(function () {
                inlineMap.invalidateSize();
            }, 150);
        });
    });







    (function () {
        const config = {
            type: @json($progressType ?? 'article'),
            id: @json($progressId ?? ($article_trans->article->id ?? null)),
            initialProgress: @json($initialProgress ?? 0),
            isAuthenticated: @json(auth()->check()),
            endpoint: @json(route('reading-progress.store')),
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        };

        const guestStorageKey = `reading_progress:${config.type}:${config.id}`;
        let maxProgress = Number(config.initialProgress) || 0;
        let lastSentProgress = maxProgress;
        let sendTimer = null;

        if (!config.isAuthenticated) {
            try {
                const savedGuest = Number(localStorage.getItem(guestStorageKey) || 0);
                if (!Number.isNaN(savedGuest) && savedGuest > maxProgress) {
                    maxProgress = savedGuest;
                    lastSentProgress = savedGuest;
                }
            } catch (e) {}
        }

        function computeScrollPercent() {
            const articleEl = document.getElementById('articleBody');
            if (!articleEl) return 0;

            const timelineEl = document.getElementById('articleTimeline');
            const endElement = (timelineEl && timelineEl.offsetHeight > 0) ? timelineEl : articleEl;

            const top = articleEl.getBoundingClientRect().top + window.scrollY;
            const bottom = endElement.getBoundingClientRect().bottom + window.scrollY;
            const totalHeight = bottom - top;

            if (totalHeight <= 0) return 0;

            // خط القراءة عند 80% من ارتفاع الشاشة ليكون الاكتمال متوافقاً مع وصول نهاية الخط الزمني
            const readerLine = window.scrollY + (window.innerHeight * 0.8);

            if (readerLine <= top) return 0;

            if (window.scrollY < 50 && bottom > window.innerHeight + 100) {
                return 0;
            }

            const percent = Math.round(((readerLine - top) / totalHeight) * 100);
            return Math.max(0, Math.min(100, percent));
        }

        function syncProgress() {
            if (maxProgress <= lastSentProgress) return;
            if (!config.isAuthenticated) {
                try {
                    localStorage.setItem(guestStorageKey, String(maxProgress));
                    lastSentProgress = maxProgress;
                } catch (e) {}
                return;
            }
            if (!config.endpoint || !config.csrfToken || !config.id) return;

            console.log('[RP SENDING]', {
                progress: maxProgress,
                scrollY: window.scrollY,
                innerHeight: window.innerHeight,
            });

            fetch(config.endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
                body: JSON.stringify({
                    type: config.type,
                    id: config.id,
                    progress: maxProgress,
                }),
                keepalive: true,
            })
            .then((res) => res.ok ? res.json() : null)
            .then((data) => {
                if (data && typeof data.progress_percent === 'number') {
                    maxProgress = Math.max(maxProgress, data.progress_percent);
                    lastSentProgress = maxProgress;
                }
            })
            .catch(() => {});
        }

        const progressBarEl = document.getElementById('readingProgress');

        function onScroll() {
            const currentPercent = computeScrollPercent();
            if (progressBarEl) {
                progressBarEl.style.width = currentPercent + '%';
            }

            // لا نحفظ أي قيمة قبل أن يمرر المستخدم فعلياً أكثر من 50px
            if (window.scrollY < 50) return;

            if (currentPercent > maxProgress) {
                maxProgress = currentPercent;
            }

            if (maxProgress >= 5 && (maxProgress - lastSentProgress >= 5 || maxProgress >= 95)) {
                clearTimeout(sendTimer);
                sendTimer = setTimeout(syncProgress, 250);
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
    })();


</script>
@endpush