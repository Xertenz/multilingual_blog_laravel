@extends('layouts.main')

@section('title', optional($game_trans)->meta_title ?? (optional($game_trans)->title . ' - ' . __('pages/games/show.title_suffix')))

@section('content')
@php
    $gameModel = $game ?? ($game_trans->game ?? null);
    $cat = $gameModel?->category;
    $catTrans = $cat?->translations->firstWhere('locale', app()->getLocale())
        ?? $cat?->translations->first();
    $gameAuthor = $game_trans->author ?? $gameModel?->user;
@endphp

<div class="container mx-auto px-4 py-8 max-w-4xl">

    <div class="mb-6">
        <a href="{{ route('games.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 transition-colors">
            &larr; {{ __('pages/games/show.back_to_games') }}
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm mb-8">

        <div class="relative h-72 sm:h-96 w-full bg-slate-900 overflow-hidden">
            @if($gameModel?->hasMedia('cover_imgs'))
                <img src="{{ $gameModel->getFirstMediaUrl('cover_imgs', 'large') }}"
                     alt="{{ $game_trans?->title }}"
                     class="w-full h-full object-cover opacity-90" />
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent"></div>

            <div class="absolute bottom-6 left-6 right-6 text-white">
                <div class="flex items-center gap-3 mb-2 flex-wrap">
                    @if($cat)
                        <div class="inline-flex items-center gap-2 flex-wrap">
                            @if($catTrans)
                                <a href="{{ route('game-categories.show', ['id' => $catTrans->id, 'slug' => $catTrans->slug]) }}"
                                   class="bg-indigo-600/90 hover:bg-indigo-600 backdrop-blur-md text-white text-xs font-semibold px-3 py-1 rounded-lg transition-colors">
                                    {{ $catTrans->name ?? $cat->label }}
                                </a>
                            @else
                                <span class="bg-indigo-600/90 backdrop-blur-md text-white text-xs font-semibold px-3 py-1 rounded-lg">
                                    {{ $cat->label }}
                                </span>
                            @endif

                            <x-follow-button
                                type="game_category"
                                :model="$cat"
                                :follow-text="__('pages/games/show.follow_category')"
                                :following-text="__('pages/games/show.following')" />
                        </div>
                    @endif

                    <span class="text-xs text-slate-300 font-medium">
                        {{ $gameModel?->developer ?? __('pages/games/show.unknown_studio') }}
                        @if($gameModel?->published_year) • {{ $gameModel->published_year }} @endif
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                    {{ $game_trans?->title }}
                </h1>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ __('pages/games/show.price_label') }}</span>
                    <span class="text-base font-extrabold text-slate-800 dark:text-white">
                        @if($game_trans->price > 0)
                            {{ $game_trans->price }} {{ $game_trans->currency ?? 'USD' }}
                        @else
                            <span class="text-emerald-600">{{ __('pages/games/show.free_or_review') }}</span>
                        @endif
                    </span>
                </div>

                <div class="h-8 w-px bg-slate-200 dark:bg-slate-700"></div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ __('pages/games/show.views_label') }}</span>
                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                        {{ number_format($game_trans->views) }}
                    </span>
                </div>
            </div>

            <div class="flex items-center flex-wrap gap-2.5">
                @if($gameAuthor && (!auth()->check() || auth()->id() !== $gameAuthor->id))
                    <x-follow-button type="author" :model="$gameAuthor" />
                @endif

                @if(isset($gameModel) && $gameModel)
                    <x-save-button type="game" :model="$gameModel" />
                @endif

                @if($game_trans->affiliate_url)
                    <a href="{{ $game_trans->affiliate_url }}" target="_blank" rel="nofollow noopener"
                       class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-5 py-2.5 rounded-md shadow-sm transition-colors flex items-center gap-2">
                        <span>🛒 {{ __('pages/games/show.get_or_buy_game') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    @include('partials.author-card', ['uploader' => $gameAuthor, 'label' => __('pages/games/show.written_reviewed_by')])

    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 sm:p-10 shadow-sm mb-8 space-y-8">
        <div class="prose dark:prose-invert max-w-none text-slate-700 dark:text-slate-300 leading-relaxed">
            {!! $game_trans->content !!}
        </div>

        @if($gameModel)
            <div class="pt-6 border-t border-slate-200 dark:border-slate-700/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                @if($gameModel->tags->count() > 0)
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-bold text-slate-400 uppercase mr-1">{{ __('pages/games/show.tags_label') }}</span>
                        @foreach($gameModel->tags as $tag)
                            @php
                                $tagTrans = $tag->translations->firstWhere('locale', app()->getLocale())
                                    ?? $tag->translations->first();
                            @endphp
                            @if($tagTrans)
                                <a href="{{ route('game-tags.show', ['id' => $tagTrans->id, 'slug' => $tagTrans->slug]) }}"
                                   class="bg-slate-100 dark:bg-slate-700/80 hover:bg-indigo-600 hover:text-white dark:hover:bg-indigo-600 text-slate-700 dark:text-slate-300 text-xs font-semibold px-3 py-1.5 rounded-xl transition-colors">
                                    {{ $tagTrans->name ?? $tag->label }}
                                </a>
                            @else
                                <span class="bg-slate-100 dark:bg-slate-700/80 text-slate-700 dark:text-slate-300 text-xs font-semibold px-3 py-1.5 rounded-xl">
                                    {{ $tag->label }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                @else
                    <span class="text-xs font-semibold text-slate-400">{{ __('pages/games/show.enjoy_review_prompt') }}</span>
                @endif

                <div class="shrink-0">
                    <x-reaction-buttons :model="$gameModel" type="game" />
                </div>
            </div>
        @endif
    </div>

    @if($gameModel)
        <livewire:comments-section :model="$gameModel" />
    @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const progressType = 'game';
    const progressId = @json($gameModel?->id);
    const initialProgress = @json((auth()->check() && $gameModel && method_exists($gameModel, 'readingProgressPercentFor')) ? (int) $gameModel->readingProgressPercentFor(auth()->id()) : 0);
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
</script>
@endpush