@extends('layouts.main')
@section('title', $media_trans->meta_title ?? $media_trans->title)

@php
    $fallbackMetaDesc = Str::limit(
        trim(strip_tags($media_trans->synopsis ?: $media_trans->review_analysis)),
        160
    );
@endphp

@section('meta_tags')
    <meta name="description" content="{{ $media_trans->meta_description ?? $fallbackMetaDesc }}">
    <meta property="og:title" content="{{ $media_trans->meta_title ?? $media_trans->title }}">
    <meta property="og:description" content="{{ $media_trans->meta_description ?? $fallbackMetaDesc }}">
    <meta property="og:type" content="video.movie">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ $media_trans->locale ?? 'en' }}">
    <meta property="og:site_name" content="Shadow Files">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $media_trans->meta_title ?? $media_trans->title }}">
    <meta name="twitter:description" content="{{ $media_trans->meta_description ?? $fallbackMetaDesc }}">

    <link rel="canonical" href="{{ url()->current() }}">

    @if($media_trans->mediaSummary->translations ?? false)
        @foreach($media_trans->mediaSummary->translations as $translation)
            <link rel="alternate"
                hreflang="{{ $translation->locale }}"
                href="{{ route('media-summaries.show', ['id' => $translation->id, 'slug' => $translation->slug]) }}">
        @endforeach
    @endif

    {{--@vite(['resources/css/show.css'])--}}
@endsection

@push('styles')
<style>
    .article-body h1, .article-body h2, .article-body h3, .article-body h4 {
        text-transform: capitalize;
    }
</style>
@endpush

@section('content')
@php
    $mediaSummaryModel = $mediaSummary ?? ($media_summary ?? ($media_trans->mediaSummary ?? null));
    $categoryObj = $media_trans->mediaSummary?->category;
    $categoryTrans = $categoryObj?->translations
        ->firstWhere('locale', app()->getLocale())
        ?? $categoryObj?->translations->first();
    $mediaAuthor = $media_trans->author ?? $mediaSummaryModel?->user;
@endphp

    <div class="container mx-auto px-4 py-12 max-w-3xl">
        <header class="mb-8 pb-6 border-b border-slate-800">
            <div class="flex items-center gap-2 mb-4 flex-wrap">
                @if($categoryObj)
                    <div class="inline-flex items-center gap-2 flex-wrap">
                        @if($categoryTrans)
                            <a href="{{ route('media-summary-categories.show', ['id' => $categoryTrans->id, 'slug' => $categoryTrans->slug]) }}"
                               class="bg-indigo-950 hover:bg-indigo-900 text-indigo-400 border border-indigo-800 px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider transition-colors">
                                {{ $categoryTrans->name ?? $categoryObj->label }}
                            </a>
                        @else
                            <span class="bg-indigo-950 text-indigo-400 border border-indigo-800 px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider">
                                {{ $categoryObj->label }}
                            </span>
                        @endif

                        <x-follow-button
                            type="media_summary_category"
                            :model="$categoryObj"
                            :follow-text="__('pages/media-summaries/show.follow_category')"
                            :following-text="__('pages/media-summaries/show.following')" />
                    </div>
                @endif

                @if($media_trans->mediaSummary->release_year)
                    <span class="text-slate-400 text-xs">• {{ $media_trans->mediaSummary->release_year }}</span>
                @endif

                @if($media_trans->mediaSummary->imdb_rating)
                    <span class="text-amber-400 text-xs font-bold flex items-center gap-1">
                        {{ __('pages/media-summaries/show.imdb_badge', ['rating' => $media_trans->mediaSummary->imdb_rating]) }}
                    </span>
                @endif
            </div>

            <h1 class="text-3xl capitalize md:text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
                {{ $media_trans->title }}
            </h1>

            @if($media_trans->mediaSummary->hasMedia('featured_imgs'))
                @php
                    $posterMedia = $media_trans->mediaSummary->getFirstMedia('featured_imgs');
                @endphp
                <div class="mb-6 rounded-2xl overflow-hidden border border-slate-800 shadow-xl max-h-[450px] flex justify-center bg-slate-900">
                    <img src="{{ $posterMedia->getUrl() }}"
                         srcset="{{ $posterMedia->getSrcset() }}"
                         sizes="(max-width: 768px) 100vw, 800px"
                         alt="{{ $media_trans->title }}"
                         class="w-full object-cover max-h-[450px]"
                         loading="lazy">
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-4 text-slate-400 text-sm">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-red-600 rtl:ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ __('pages/media-summaries/show.added_date', ['date' => $media_trans->created_at->translatedFormat('F j, Y')]) }}</span>
                    </div>

                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-red-600 rtl:ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>{{ trans_choice('pages/media-summaries/show.views_count', $media_trans->views, ['count' => $media_trans->views]) }}</span>
                    </div>
                </div>

                <div class="flex items-center flex-wrap gap-2">
                    @if($mediaAuthor && (!auth()->check() || auth()->id() !== $mediaAuthor->id))
                        <x-follow-button type="author" :model="$mediaAuthor" />
                    @endif

                    @if(isset($mediaSummaryModel) && $mediaSummaryModel)
                        <x-save-button type="media_summary" :model="$mediaSummaryModel" />
                    @endif
                </div>
            </div>
        </header>

        @include('partials.author-card', ['uploader' => $media_trans->author, 'label' => __('pages/media-summaries/show.reviewed_analyzed_by')])

        @if($media_trans->synopsis)
            <section class="mb-10">
                <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-red-600"></span>
                    {{ __('pages/media-summaries/show.synopsis_heading') }}
                </h2>
                <div class="article-body text-slate-200 leading-relaxed space-y-4">
                    {!! nl2br(e($media_trans->synopsis)) !!}
                </div>
            </section>
        @endif

        @if($media_trans->review_analysis)
            <section class="mb-10 bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6">
                <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                    {{ __('pages/media-summaries/show.review_analysis_heading') }}
                </h2>
                <div class="article-body text-slate-200 leading-relaxed space-y-4">
                    {!! $media_trans->review_analysis !!}
                </div>
            </section>
        @endif

        @php
            $mediaTags = $media_trans->mediaSummary?->tags ?? collect();
        @endphp

        @if($mediaTags->count() > 0)
            <div class="flex items-center gap-2 flex-wrap mb-8">
                <span class="text-xs font-bold text-slate-400 uppercase mr-2">{{ __('pages/media-summaries/show.tags_label') }}</span>
                @foreach($mediaTags as $tag)
                    @php
                        $tagTrans = $tag->translations->firstWhere('locale', app()->getLocale())
                            ?? $tag->translations->first();
                    @endphp
                    @if($tagTrans)
                        <a href="{{ route('media-summary-tags.show', ['id' => $tagTrans->id, 'slug' => $tagTrans->slug]) }}"
                           class="bg-slate-800 hover:bg-red-600 text-slate-300 hover:text-white text-xs font-semibold px-3 py-1.5 rounded-xl transition-colors">
                            # {{ $tagTrans->name ?? $tag->label }}
                        </a>
                    @else
                        <span class="bg-slate-800 text-slate-300 text-xs font-semibold px-3 py-1.5 rounded-xl">
                            # {{ $tag->label }}
                        </span>
                    @endif
                @endforeach
            </div>
        @endif

        <div class="mt-8 pt-6 border-t border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-6 bg-slate-900/20 p-4 rounded-xl">
                <div class="flex items-center flex-wrap gap-2">
                    <span class="text-slate-500 text-xs font-medium">{{ __('pages/media-summaries/show.share_label') }}</span>
                    <button onclick="shareOnTwitter()" class="px-2.5 py-1 text-xs rounded bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white transition">{{ __('pages/media-summaries/show.share_twitter') }}</button>
                    <button onclick="shareOnFacebook()" class="px-2.5 py-1 text-xs rounded bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white transition">{{ __('pages/media-summaries/show.share_facebook') }}</button>
                    <button onclick="copyLink()" class="px-2.5 py-1 text-xs rounded bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white transition">{{ __('pages/media-summaries/show.copy_link') }}</button>
                </div>
            </div>
        </div>

        @if($mediaSummaryModel)
            <x-reaction-buttons :model="$mediaSummaryModel" type="media_summary" />
        @endif

        <div class="mt-8">
            <livewire:comments-section :model="$media_trans->mediaSummary" />
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const progressType = 'media_summary';
            const progressId = @json($mediaSummaryModel?->id);
            const initialProgress = @json((auth()->check() && $mediaSummaryModel && method_exists($mediaSummaryModel, 'readingProgressPercentFor')) ? (int) $mediaSummaryModel->readingProgressPercentFor(auth()->id()) : 0);
            const isAuthenticated = @json(auth()->check());
            const storageKey = `reading_progress:${progressType}:${progressId}`;
            const endpointUrl = @json(\Illuminate\Support\Facades\Route::has('reading-progress.store') ? route('reading-progress.store') : url('/reading-progress'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            if (!progressId) return;

            let maxProgress = Math.max(0, Math.min(100, Number(initialProgress) || 0));
            let userInteracted = false;
            let pageReadyForTracking = false;
            let lastSentProgress = maxProgress;
            let saveTimer = null;

            if (!isAuthenticated) {
                try {
                    const localSaved = Number(localStorage.getItem(storageKey) || 0);
                    if (!Number.isNaN(localSaved) && localSaved > maxProgress) {
                        maxProgress = Math.max(0, Math.min(100, localSaved));
                    }
                } catch (e) {}
            }

            setTimeout(function () { pageReadyForTracking = true; }, 800);

            const markInteracted = function () { userInteracted = true; };
            window.addEventListener('wheel', markInteracted, { passive: true });
            window.addEventListener('touchstart', markInteracted, { passive: true });
            window.addEventListener('keydown', function (e) {
                if (['ArrowDown', 'ArrowUp', 'PageDown', 'PageUp', 'Space', ' '].includes(e.key)) {
                    userInteracted = true;
                }
            });

            function computeScrollPercent() {
                const doc = document.documentElement;
                const scrollTop = window.scrollY || doc.scrollTop || 0;
                const scrollHeight = Math.max(doc.scrollHeight, document.body ? document.body.scrollHeight : 0);
                const clientHeight = window.innerHeight || doc.clientHeight || 0;
                const scrollable = scrollHeight - clientHeight;
                if (scrollable <= 0) return 100;
                return Math.max(0, Math.min(100, Math.round((scrollTop / scrollable) * 100)));
            }

            function persistProgress(percent, immediate = false) {
                const clamped = Math.max(0, Math.min(100, Math.round(percent)));
                if (clamped <= maxProgress && !immediate) return;
                maxProgress = Math.max(maxProgress, clamped);

                try { localStorage.setItem(storageKey, String(maxProgress)); } catch (e) {}

                if (!isAuthenticated || !endpointUrl) return;

                const sendRequest = function () {
                    if (maxProgress <= lastSentProgress && !immediate) return;
                    lastSentProgress = maxProgress;

                    fetch(endpointUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            type: progressType,
                            readable_type: progressType,
                            id: progressId,
                            readable_id: progressId,
                            progress: maxProgress,
                            percentage: maxProgress,
                        }),
                    }).catch(function () {});
                };

                clearTimeout(saveTimer);
                if (immediate) sendRequest();
                else saveTimer = setTimeout(sendRequest, 400);
            }

            window.addEventListener('scroll', function () {
                if (!pageReadyForTracking || !userInteracted) return;
                const current = computeScrollPercent();
                if (current > maxProgress) persistProgress(current, current >= 100);
            }, { passive: true });
        });

        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(@json($media_trans->title));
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
                        title: @json(__('pages/media-summaries/show.copied_title')),
                        text: @json(__('pages/media-summaries/show.copied_text')),
                    });
                }
            });
        }
    </script>
@endpush