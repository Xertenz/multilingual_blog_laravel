@extends('layouts.main')
@section('title', __('pages/book_categories/index.page_title') . ' - ' . config('app.name'))

@section('content')
@php
    $currentLocale = app()->getLocale();
@endphp

<div class="container mx-auto px-4 py-8">

    <!-- ترويسة الصفحة -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 mb-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ __('pages/book_categories/index.heading') }}
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ __('pages/book_categories/index.subtitle') }}
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0 self-start sm:self-center">
            <span class="inline-flex items-center px-2.5 py-1 bg-slate-900 text-gray-300 text-[11px] rounded-md border border-slate-800">
                {{ trans_choice('pages/book_categories/index.categories_count', $categories->count(), ['count' => $categories->count()]) }}
            </span>
            <a href="{{ route('books.index') }}"
               class="inline-flex items-center px-2.5 py-1 bg-slate-900 hover:bg-slate-800 text-gray-300 text-[11px] font-medium rounded-md border border-slate-800 transition-colors">
                {{ __('pages/book_categories/index.all_books') }}
            </a>
        </div>
    </div>

    <!-- شبكة فئات الكتب -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($categories as $category)
            @php
                $trans = $category->translations->firstWhere('locale', $currentLocale)
                    ?? $category->translations->first();
                $name = $trans->name ?? $category->label;
                $desc = $trans->description ?? $trans->meta_description ?? '';
                $media = $category->getFirstMedia('featured_imgs');

                $imageUrl = asset('images/default-category.jpg');
                if ($media) {
                    if ($media->hasGeneratedConversion('thumb')) {
                        $imageUrl = $media->getUrl('thumb');
                    } elseif ($media->hasGeneratedConversion('medium')) {
                        $imageUrl = $media->getUrl('medium');
                    } else {
                        $imageUrl = $media->getUrl();
                    }
                }

                $booksCount = $category->published_books_count ?? $category->books_count ?? 0;
            @endphp

            <div class="group bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative h-36 w-full overflow-hidden bg-slate-950">
                        @if($trans)
                            <a href="{{ route('book-categories.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}" class="block w-full h-full">
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500">
                            </a>
                        @else
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover opacity-80">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent pointer-events-none"></div>

                        <span class="absolute top-3 right-3 bg-slate-950/85 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                            {{ trans_choice('pages/book_categories/index.books_count', $booksCount, ['count' => $booksCount]) }}
                        </span>
                    </div>

                    <div class="p-4">
                        <h2 class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-1">
                            @if($trans)
                                <a href="{{ route('book-categories.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}">
                                    {{ $name }}
                                </a>
                            @else
                                <span>{{ $name }}</span>
                            @endif
                        </h2>

                        <p class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                            {{ $desc ?: __('pages/book_categories/index.no_description') }}
                        </p>
                    </div>
                </div>

                <div class="p-4 pt-3 border-t border-slate-800/80 flex items-center justify-between gap-2">
                    <x-follow-button type="book_category" :model="$category" />

                    @if($trans)
                        <a href="{{ route('book-categories.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}"
                           class="text-xs font-semibold text-red-500 hover:text-red-400 flex items-center gap-1 shrink-0 transition">
                            <span>{{ __('pages/book_categories/index.browse') }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-[#0f1526] border border-slate-800 rounded-xl">
                <p class="text-sm text-gray-400">{{ __('pages/book_categories/index.no_categories') }}</p>
            </div>
        @endforelse
    </div>

</div>
@endsection