@extends("layouts.main")
@section('title', $translation->title ?? 'Book Summary')

@section('content')
<div class="container mx-auto py-12 px-4 max-w-4xl">

    <!-- Back Link -->
    <div class="mb-6">
        <a href="{{ route('books.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white flex items-center gap-1 transition">
            &larr; Back to Book Summaries
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-xs overflow-hidden p-6 md:p-10 mb-8 text-slate-200">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Cover Image & Buy Button Column with optimized srcset -->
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
                             alt="{{ $translation->title ?? 'Book Cover' }}"
                             fetchpriority="high"
                             loading="eager"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-500 text-xs">No Cover Image</div>
                    @endif
                </div>

                @if($translation->affiliate_url)
                    <a href="{{ $translation->affiliate_url }}" target="_blank" rel="nofollow noopener"
                       class="w-full flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm py-3 px-4 rounded-xl shadow-md transition duration-200">
                        <span>Buy Book</span>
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
                        {{ $translation->title ?? 'N/A' }}
                    </h1>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <p class="text-sm text-slate-400">
                                Author:
                                @if($book->author)
                                    <a href="{{ route('authors.show', ['id' => $book->author->id, 'tab' => 'books']) }}"
                                       class="font-bold text-slate-200 hover:text-red-500 transition">
                                        {{ $book->author->name }}
                                    </a>
                                @else
                                    <span class="font-bold text-slate-200">N/A</span>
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

                <!-- Author card here -->
                @include('partials.author-card', ['uploader' => $translation->uploader, 'label' => __('Translated & Summarized By'), 'bgClass' => 'bg-slate-800/80 border border-slate-700/60 text-slate-200'])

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
                                    <span class="text-slate-400 block text-[10px]">Category</span>
                                    <span class="font-semibold text-indigo-400">{{ $catTrans->name ?? $book->category->label }}</span>
                                </a>
                            @else
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Category</span>
                                    <span class="font-semibold text-indigo-400">{{ $book->category->label }}</span>
                                </div>
                            @endif

                            <x-follow-button
                                type="book_category"
                                :model="$book->category"
                                :follow-text="__('Follow Category')"
                                :following-text="__('Following')" />
                        </div>
                    @endif

                    @if($book->published_year)
                        <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                            <span class="text-slate-400 block text-[10px]">Published Year</span>
                            <span class="font-semibold text-slate-200">{{ $book->published_year }}</span>
                        </div>
                    @endif

                    @if($book->pages_count)
                        <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                            <span class="text-slate-400 block text-[10px]">Pages</span>
                            <span class="font-semibold text-slate-200">{{ $book->pages_count }} Pages</span>
                        </div>
                    @endif

                    @if($translation->price)
                        <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                            <span class="text-slate-400 block text-[10px]">Price</span>
                            <span class="font-semibold text-emerald-400">{{ $translation->currency ?? 'USD' }} {{ $translation->price }}</span>
                        </div>
                    @endif

                    <div class="bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                        <span class="text-slate-400 block text-[10px]">Views</span>
                        <span class="font-semibold text-slate-200">{{ number_format($translation->views) }}</span>
                    </div>

                </div>

                <!-- Summary / Review Text -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Book Summary & Insights</h3>
                    <div class="prose prose-invert max-w-none text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                        {!! $translation->summary ?? 'No summary provided for this language yet.' !!}
                    </div>
                </div>

                <x-reaction-buttons :model="$book" type="book" :endpoint="route('reactions.toggle')" />

                <!-- Book Tags -->
                @if($book->tags->count() > 0)
                    <div class="pt-4 border-t border-slate-800">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Book Tags</h3>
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
                                        # {{ $tagName }}
                                    </a>
                                @else
                                    <span class="bg-slate-800 text-slate-300 text-xs px-3 py-1 rounded-full font-medium border border-slate-700/60">
                                        # {{ $tagName }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

        </div>

    </div>

    <!-- قسم التعليقات والنقاشات الموحد لملخص الكتاب -->
    <livewire:comments-section :model="$book" />

</div>
@endsection

@push('scripts')
    <script>
    async function toggleReaction(type, reaction, id, url) {
        const likeBtn = document.getElementById(`${type}-like-${id}`);
        const dislikeBtn = document.getElementById(`${type}-dislike-${id}`);
        if (!likeBtn || !dislikeBtn) return;

        const likeOutline = document.getElementById(`${type}-like-icon-outline-${id}`);
        const likeSolid = document.getElementById(`${type}-like-icon-solid-${id}`);
        const dislikeOutline = document.getElementById(`${type}-dislike-icon-outline-${id}`);
        const dislikeSolid = document.getElementById(`${type}-dislike-icon-solid-${id}`);

        const activeClass = reaction === 'like'
            ? 'flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg transition duration-200 border bg-emerald-950/80 text-emerald-400 border-emerald-800/60 cursor-pointer'
            : 'flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg transition duration-200 border bg-rose-950/80 text-rose-400 border-rose-800/60 cursor-pointer';

        const inactiveClass = reaction === 'like'
            ? 'flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-300 hover:text-emerald-400 hover:bg-slate-700/60 rounded-lg border border-transparent transition duration-200 cursor-pointer'
            : 'flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-300 hover:text-rose-400 hover:bg-slate-700/60 rounded-lg border border-transparent transition duration-200 cursor-pointer';

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ model_type: type, id, type: reaction }),
            });

            if (response.status === 401) {
                window.location.href = "{{ route('login') }}";
                return;
            }

            const data = await response.json();
            if (!response.ok) {
                if (typeof window.showToast === 'function' && data.error) {
                    window.showToast({ icon: 'warning', title: 'Notice', text: data.error });
                }
                return;
            }

            document.getElementById(`${type}-like-count-${id}`).textContent = `(${data.likes})`;
            document.getElementById(`${type}-dislike-count-${id}`).textContent = `(${data.dislikes})`;

            const targetBtn = reaction === 'like' ? likeBtn : dislikeBtn;
            const otherBtn = reaction === 'like' ? dislikeBtn : likeBtn;
            const targetOutline = reaction === 'like' ? likeOutline : dislikeOutline;
            const targetSolid = reaction === 'like' ? likeSolid : dislikeSolid;
            const otherOutline = reaction === 'like' ? dislikeOutline : likeOutline;
            const otherSolid = reaction === 'like' ? dislikeSolid : likeSolid;

            if (targetBtn.getAttribute('data-active') === 'true') {
                targetBtn.setAttribute('data-active', 'false');
                targetBtn.className = inactiveClass;
                targetOutline?.classList.remove('hidden');
                targetSolid?.classList.add('hidden');
            } else {
                targetBtn.setAttribute('data-active', 'true');
                targetBtn.className = activeClass;
                targetOutline?.classList.add('hidden');
                targetSolid?.classList.remove('hidden');

                otherBtn.setAttribute('data-active', 'false');
                otherBtn.className = reaction === 'like'
                    ? 'flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-300 hover:text-rose-400 hover:bg-slate-700/60 rounded-lg border border-transparent transition duration-200 cursor-pointer'
                    : 'flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-300 hover:text-emerald-400 hover:bg-slate-700/60 rounded-lg border border-transparent transition duration-200 cursor-pointer';
                otherOutline?.classList.remove('hidden');
                otherSolid?.classList.add('hidden');
            }
        } catch (err) {
            console.error('Error toggling reaction:', err);
        }
    }
    </script>
@endpush