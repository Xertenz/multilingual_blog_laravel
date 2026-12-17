@extends("layouts.main")
@section('title', $translation->title ?? __('pages/books/show.default_title'))

@section('content')
<div class="container mx-auto py-12 px-4 max-w-4xl">

    <!-- Back Link -->
    <div class="mb-6">
        <a href="{{ route('books.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white flex items-center gap-1 transition">
            &larr; {{ __('pages/books/show.back_to_summaries') }}
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-xs overflow-hidden p-6 md:p-10 mb-8 text-slate-200">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Cover Image & Buy Button Column -->
            <div class="space-y-4">
                <div class="relative h-80 md:h-96 bg-slate-950 rounded-2xl overflow-hidden border border-slate-800 shadow-xs">
                    @php
                        $media = null;
                        if ($translation && $translation->hasMedia('cover_imgs')) {
                            $media = $translation->getFirstMedia('cover_imgs');
                        } elseif ($book->hasMedia('cover_imgs')) {
                            $media = $book->getFirstMedia('cover_imgs');
                        }
                    @endphp

                    @if($media)
                        <img src="{{ $media->getUrl('large') }}"
                             srcset="{{ $media->getUrl('medium') }} 500w, {{ $media->getUrl('large') }} 1000w"
                             sizes="(max-width: 768px) 100vw, 400px"
                             alt="{{ $translation->title ?? __('pages/books/show.cover_alt') }}"
                             fetchpriority="high"
                             loading="eager"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-500 text-xs">{{ __('pages/books/show.no_cover_image') }}</div>
                    @endif
                </div>

                @if($translation->affiliate_url)
                    <a href="{{ $translation->affiliate_url }}" target="_blank" rel="nofollow noopener"
                       class="w-full flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm py-3 px-4 rounded-xl shadow-md transition duration-200">
                        <span>{{ __('pages/books/show.buy_book') }}</span>
                        @if($translation->price)
                            <span class="bg-emerald-800/80 px-2 py-0.5 rounded-md text-xs font-semibold">
                                {{ $translation->currency ?? 'USD' }} {{ $translation->price }}
                            </span>
                        @endif
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                @endif
            </div>

            <!-- Book Content & Details Column -->
            <div class="md:col-span-2 space-y-6">
                <div class="space-y-3">
                    <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
                        {{ $translation->title ?? __('pages/books/show.not_available') }}
                    </h1>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <p class="text-sm text-slate-400">
                                {{ __('pages/books/show.author_label') }}
                                @if($book->author)
                                    <a href="{{ route('authors.show', ['id' => $book->author->id, 'tab' => 'books']) }}"
                                       class="font-bold text-slate-200 hover:text-red-500 transition">
                                        {{ $book->author->name }}
                                    </a>
                                @else
                                    <span class="font-bold text-slate-200">{{ __('pages/books/show.not_available') }}</span>
                                @endif
                            </p>

                            @if($book->author && (!auth()->check() || auth()->id() !== $book->author->id))
                                <x-follow-button type="author" :model="$book->author" />
                            @endif
                        </div>

                        @if(isset($book) && $book)
                            <x-save-button type="book" :model="$book" />
                        @endif
                    </div>
                </div>

                @include('partials.author-card', ['uploader' => $translation->uploader, 'label' => __('pages/books/show.translated_summarized_by'), 'bgClass' => 'bg-slate-800/80 border border-slate-700/60 text-slate-200'])

                <!-- Meta Badges -->
                <div class="flex flex-wrap gap-3 py-3 border-y border-slate-800 text-xs text-slate-300">

                    @if($book->category)
                        @php
                            $catTrans = $book->category->translations->where('locale', app()->getLocale())->first()
                                ?? $book->category->translations->first();
                        @endphp
                        <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700 flex items-center gap-3">
                            @if($catTrans)
                                <a href="{{ route('book-categories.show', ['id' => $catTrans->id, 'slug' => $catTrans->slug]) }}"
                                   class="hover:text-indigo-300 transition-colors">
                                    <span class="text-slate-400 block text-[10px]">{{ __('pages/books/show.category_label') }}</span>
                                    <span class="font-semibold text-indigo-400">{{ $catTrans->name ?? $book->category->label }}</span>
                                </a>
                            @else
                                <div>
                                    <span class="text-slate-400 block text-[10px]">{{ __('pages/books/show.category_label') }}</span>
                                    <span class="font-semibold text-indigo-400">{{ $book->category->label }}</span>
                                </div>
                            @endif

                            <x-follow-button
                                type="book_category"
                                :model="$book->category"
                                :follow-text="__('pages/books/show.follow_category')"
                                :following-text="__('pages/books/show.following')" />
                        </div>
                    @endif

                    @if($book->published_year)
                        <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                            <span class="text-slate-400 block text-[10px]">{{ __('pages/books/show.published_year_label') }}</span>
                            <span class="font-semibold text-slate-200">{{ $book->published_year }}</span>
                        </div>
                    @endif

                    @if($book->pages_count)
                        <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                            <span class="text-slate-400 block text-[10px]">{{ __('pages/books/show.pages_label') }}</span>
                            <span class="font-semibold text-slate-200">{{ trans_choice('pages/books/show.pages_count', $book->pages_count, ['count' => $book->pages_count]) }}</span>
                        </div>
                    @endif

                    @if($translation->price)
                        <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                            <span class="text-slate-400 block text-[10px]">{{ __('pages/books/show.price_label') }}</span>
                            <span class="font-semibold text-emerald-400">{{ $translation->currency ?? 'USD' }} {{ $translation->price }}</span>
                        </div>
                    @endif

                    <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                        <span class="text-slate-400 block text-[10px]">{{ __('pages/books/show.views_label') }}</span>
                        <span class="font-semibold text-slate-200">{{ number_format($translation->views) }}</span>
                    </div>

                </div>

                <!-- Summary / Review Text -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">{{ __('pages/books/show.summary_heading') }}</h3>
                    <div class="prose prose-invert max-w-none text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                        {!! $translation->summary ?? __('pages/books/show.no_summary') !!}
                    </div>
                </div>

                <!-- Book Tags -->
                @if($book->tags->count() > 0)
                    <div class="pt-4 border-t border-slate-800">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">{{ __('pages/books/show.tags_heading') }}</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($book->tags as $tag)
                                @php
                                    $tagTrans = $tag->translations->where('locale', app()->getLocale())->first()
                                        ?? $tag->translations->first();
                                    $tagName = $tagTrans->name ?? $tag->label;
                                @endphp
                                @if($tagTrans)
                                    <a href="{{ route('book-tags.show', ['id' => $tagTrans->id, 'slug' => $tagTrans->slug]) }}"
                                       class="bg-slate-800 hover:bg-red-600 text-slate-300 hover:text-white text-xs px-3 py-1 rounded-full transition font-medium border border-slate-700/60">
                                        {{ $tagName }}
                                    </a>
                                @else
                                    <span class="bg-slate-800 text-slate-300 text-xs px-3 py-1 rounded-full font-medium border border-slate-700/60">
                                        {{ $tagName }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Book Reactions -->
                <div class="pt-4 border-t border-slate-800 flex items-center justify-between flex-wrap gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        {{ __('pages/books/show.rate_summary') }}
                    </span>
                    <x-reaction-buttons :model="$book" type="book" :endpoint="route('reactions.toggle')" />
                </div>

            </div>

        </div>

    </div>

    <!-- قسم التعليقات والنقاشات الموحد لملخص الكتاب -->
    <livewire:comments-section :model="$book" />

</div>
@endsection



@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const progressType = 'book';
    const progressId = @json($book->id);
    const initialProgress = @json(auth()->check() ? (int) $book->readingProgressPercentFor(auth()->id()) : 0);
    const isAuthenticated = @json(auth()->check());
    const storageKey = `reading_progress:${progressType}:${progressId}`;
    const endpointUrl = @json(\Illuminate\Support\Facades\Route::has('reading-progress.store') ? route('reading-progress.store') : url('/reading-progress'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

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

    setTimeout(function () {
        pageReadyForTracking = true;
    }, 800);

    const markInteracted = function () {
        userInteracted = true;
    };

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
        const scrollHeight = Math.max(
            doc.scrollHeight,
            document.body ? document.body.scrollHeight : 0
        );
        const clientHeight = window.innerHeight || doc.clientHeight || 0;
        const scrollable = scrollHeight - clientHeight;

        if (scrollable <= 0) {
            return 100;
        }

        const raw = Math.round((scrollTop / scrollable) * 100);
        return Math.max(0, Math.min(100, raw));
    }

    function persistProgress(percent, immediate = false) {
        const clamped = Math.max(0, Math.min(100, Math.round(percent)));
        if (clamped <= maxProgress && !immediate) {
            return;
        }
        maxProgress = Math.max(maxProgress, clamped);

        try {
            localStorage.setItem(storageKey, String(maxProgress));
        } catch (e) {}

        if (!isAuthenticated || !endpointUrl) {
            return;
        }

        const sendRequest = function () {
            if (maxProgress <= lastSentProgress && !immediate) {
                return;
            }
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

        if (immediate) {
            clearTimeout(saveTimer);
            sendRequest();
        } else {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(sendRequest, 400);
        }
    }

    window.addEventListener('scroll', function () {
        if (!pageReadyForTracking || !userInteracted) {
            return;
        }
        const current = computeScrollPercent();
        if (current > maxProgress) {
            persistProgress(current, current >= 100);
        }
    }, { passive: true });
});
</script>
@endpush