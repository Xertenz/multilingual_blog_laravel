@extends("layouts.main")
@section('title', ($category_trans->meta_title ?? $category_trans->name ?? $category_trans->category?->label) . ' - ' . __('pages/books/category.title_suffix'))

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 mb-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ $category_trans->name ?? $category_trans->category?->label }}
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ $category_trans->description ?? $category_trans->meta_description ?? __('pages/books/category.default_subtitle') }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0 self-start sm:self-center">
            @if($category_trans->category)
                <x-follow-button type="book_category" :model="$category_trans->category" />
            @endif

            <span class="inline-flex items-center px-2.5 py-1 bg-slate-900 text-gray-300 text-[11px] rounded-md border border-slate-800">
                {{ trans_choice('pages/books/category.books_count', $translations->total(), ['count' => $translations->total()]) }}
            </span>
            <a href="{{ route('books.index') }}"
               class="inline-flex items-center px-2.5 py-1 bg-slate-900 hover:bg-slate-800 text-gray-300 text-[11px] font-medium rounded-md border border-slate-800 transition-colors">
                {{ __('pages/books/category.all_books') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($translations as $trans)
            @php
                $book = $trans->book;

                $media = null;
                if ($trans->hasMedia('cover_imgs')) {
                    $media = $trans->getFirstMedia('cover_imgs');
                } elseif ($book && $book->hasMedia('cover_imgs')) {
                    $media = $book->getFirstMedia('cover_imgs');
                }
                $imageUrl = $media ? $media->getUrl('medium') : asset('images/default-book.jpg');

                $catName = $category_trans->name
                    ?? optional($book?->category?->translations->firstWhere('locale', app()->getLocale()))->name
                    ?? $book?->category?->label;

                $authorName = $book?->author->name ?? $trans->author->name ?? __('pages/books/category.unknown_author');
            @endphp

            <a href="{{ route('books.show', ['id' => $trans->id, 'slug' => $trans->slug ?? 'book']) }}"
               class="group relative bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">

                <div>
                    <div class="relative h-80 w-full overflow-hidden bg-slate-950">
                        @if($media)
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $trans->title ?? __('pages/books/category.cover_alt') }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 ease-in-out">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-500 text-xs">{{ __('pages/books/category.no_cover_image') }}</div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent"></div>

                        @if($catName)
                            <span class="absolute top-3 left-3 bg-slate-950/80 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                                {{ $catName }}
                            </span>
                        @endif

                        @if($book && $book->published_year)
                            <span class="absolute top-3 right-3 bg-slate-950/80 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                                {{ $book->published_year }}
                            </span>
                        @endif

                        @if($trans->price)
                            <span class="absolute bottom-3 right-3 bg-red-600/90 backdrop-blur-md text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-lg">
                                {{ $trans->currency ?? 'USD' }} {{ $trans->price }}
                            </span>
                        @endif
                    </div>

                    @if($book)
                        <x-reading-progress-bar type="book" :model="$book" />
                    @endif

                    <div class="p-4">
                        <div class="text-[11px] text-indigo-400 font-medium mb-1 truncate">
                            {{ __('pages/books/category.by_author', ['author' => $authorName]) }}
                        </div>

                        <h2 class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                            {{ $trans->title ?? __('pages/books/category.untitled') }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                            {{ Str::limit(strip_tags($trans->summary ?? ''), 100) }}
                        </p>
                    </div>
                </div>

                <div class="p-4 pt-3 border-t border-slate-850 flex items-center justify-between text-xs text-slate-400">
                    <span class="truncate max-w-[120px]">
                        📖
                        @if($book && $book->pages_count)
                            {{ trans_choice('pages/books/category.pages_count', $book->pages_count, ['count' => $book->pages_count]) }}
                        @else
                            {{ __('pages/books/category.book') }}
                        @endif
                    </span>

                    <span class="text-red-500 font-semibold flex items-center gap-1 shrink-0">
                        <span>{{ __('pages/books/category.read_summary') }}</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full py-12 text-center bg-[#0f1526] border border-slate-800 rounded-xl">
                <p class="text-sm text-gray-400">{{ __('pages/books/category.empty_state') }}</p>
            </div>
        @endforelse
    </div>

    @if($translations->hasPages())
        <div class="mt-10">
            {{ $translations->links() }}
        </div>
    @endif

</div>
@endsection