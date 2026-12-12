@extends('layouts.main')

@section('title', __('pages/categories/index.title') . ' - ' . config('app.name'))

@section('content')
<div class="container mx-auto px-4 py-8 space-y-10">

    <!-- رأس الصفحة — موحّد مع بقية الصفحات -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ __('pages/categories/index.title') }}
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ __('pages/categories/index.description') }}
            </p>
        </div>

        <div class="shrink-0 self-start sm:self-center">
            <span class="inline-block px-2.5 py-1 bg-slate-900 text-gray-300 text-[11px] rounded-md border border-slate-800">
                {{ trans_choice('pages/categories/index.total_categories', $totalCategoriesCount, ['count' => $totalCategoriesCount]) }}
            </span>
        </div>
    </div>

    @php
        $hasAnyCategories = collect($groupedSections)->sum(fn ($sec) => $sec['categories']->count()) > 0;
    @endphp

    @if($hasAnyCategories)
        @foreach($groupedSections as $sectionKey => $sectionData)
            @php
                $meta = $sectionData['meta'];
                $sectionCategories = $sectionData['categories'];
            @endphp

            @if($sectionCategories->isNotEmpty())
                <section class="space-y-4">
                    <!-- عنوان المجموعة لكل قسم -->
                    <div class="flex items-center justify-between border-b border-slate-800 pb-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1.5 h-5 bg-red-600 rounded-full"></span>
                            <h2 class="text-base md:text-lg font-bold text-white">
                                {{ $meta['label'] }}
                            </h2>
                            <span class="px-2 py-0.5 bg-slate-900 text-gray-400 text-[11px] rounded-md border border-slate-800">
                                {{ $sectionCategories->count() }}
                            </span>
                        </div>

                        @if(!empty($meta['index_route']))
                            <a href="{{ route($meta['index_route']) }}"
                               class="text-xs font-semibold text-red-400 hover:text-red-300 transition">
                                {{ __('pages/categories/index.view_all') }} &rarr;
                            </a>
                        @endif
                    </div>

                    <!-- شبكة فئات القسم -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($sectionCategories as $cat)
                            @php
                                $cat_trans = $cat->translations->first();
                                $catName = $cat_trans ? $cat_trans->name : $cat->label;
                                $catDesc = $cat_trans ? $cat_trans->description : '';
                                $catSlug = $cat_trans ? $cat_trans->slug : $cat->label;
                                $catId = $cat_trans ? $cat_trans->id : $cat->id;

                                $imageUrl = $cat->getFirstMediaUrl('featured_imgs', 'medium')
                                    ?: ($cat->getFirstMediaUrl('featured_imgs') ?: asset('images/default-category.jpg'));

                                $itemsCount = match ($cat->section) {
                                    'article' => $cat->published_articles_count ?? 0,
                                    'book' => $cat->published_books_count ?? 0,
                                    'game' => $cat->published_games_count ?? 0,
                                    'media_summary' => $cat->published_media_summaries_count ?? 0,
                                    default => 0,
                                };

                                $showUrl = route($meta['show_route'], ['id' => $catId, 'slug' => $catSlug]);
                            @endphp

                            <a href="{{ $showUrl }}"
                               class="group relative bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">

                                <div>
                                    <!-- صورة التصنيف -->
                                    <div class="relative h-40 w-full overflow-hidden bg-slate-950">
                                        <img src="{{ $imageUrl }}" alt="{{ $catName }}" loading="lazy"
                                             class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 ease-in-out">
                                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent"></div>

                                        <!-- عداد العناصر -->
                                        <span class="absolute top-3 right-3 bg-slate-950/80 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                                            {{ $itemsCount }} {{ $meta['count_label'] }}
                                        </span>
                                    </div>

                                    <!-- محتوى البطاقة -->
                                    <div class="p-4">
                                        <h3 class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                                            {{ $catName }}
                                        </h3>
                                        <p class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                                            {{ $catDesc ? Str::limit(strip_tags($catDesc), 120) : __('pages/categories/index.no_description') }}
                                        </p>
                                    </div>
                                </div>

                                <!-- الشريط السفلي — موحّد مع بقية البطاقات -->
                                <div class="p-4 pt-3 border-t border-slate-850 flex items-center justify-between text-xs text-slate-400">
                                    <span class="truncate max-w-[130px]">
                                        📁 {{ $meta['label'] }}
                                    </span>

                                    <span class="text-red-500 font-semibold flex items-center gap-1 shrink-0">
                                        <span>{{ __('pages/categories/index.explore_archives') }}</span>
                                        <svg class="w-4 h-4 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    @else
        <div class="py-12 text-center bg-[#0f1526] border border-slate-800 rounded-xl">
            <p class="text-sm text-gray-400">{{ __('pages/categories/index.no_categories_found') }}</p>
        </div>
    @endif
</div>
@endsection