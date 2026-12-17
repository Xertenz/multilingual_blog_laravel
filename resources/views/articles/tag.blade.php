@extends('layouts.main')
@section('title', ($tag_trans->meta_title ?? $tag_trans->name ?? $tag_trans->tag?->label) . ' - ' . config('app.name'))

@section('meta_tags')
    <meta name="description" content="{{ $tag_trans->meta_description ?? $tag_trans->description ?? '' }}">
@endsection

@section('content')
@php
    $activeCaseStatus = $selectedCaseStatus
        ?? \App\Enums\CaseStatus::tryFrom((string) request('case_status'));
    $baseQuery = request()->except(['case_status', 'page']);
@endphp

<div class="container mx-auto px-4 py-8">

    <!-- رأس الصفحة + شريط تصفية حالة القضية -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl shadow-md mb-6 overflow-hidden">
        <div class="px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                    <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                        {{ $tag_trans->name ?? $tag_trans->tag?->label }}
                    </h1>
                </div>

                @if(!empty($tag_trans->description))
                    <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                        {{ $tag_trans->description }}
                    </p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0 self-start md:self-center">
                @if($tag_trans->tag)
                    <x-follow-button type="article_tag" :model="$tag_trans->tag" />
                @endif

                <span class="inline-flex items-center px-2.5 py-1.5 bg-slate-900 text-gray-300 text-[11px] rounded-lg border border-slate-800">
                    {{ trans_choice('pages/articles/tag.articles_count', $articles->total(), ['count' => $articles->total()]) }}
                </span>
            </div>
        </div>

        <!-- شريط التصفية -->
        <div class="bg-[#0a0f1f]/75 border-t border-slate-800/90 px-5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <span class="font-semibold text-slate-300">{{ __('pages/articles/tag.filter_by_case_status') }}</span>
                @if($activeCaseStatus)
                    <span class="text-slate-600">•</span>
                    <span class="text-[11px] text-red-400">
                        {{ trans_choice('pages/articles/tag.matching_count', $articles->total(), ['count' => $articles->total()]) }}
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['case_status' => null])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all {{ is_null($activeCaseStatus) ? 'bg-red-600 text-white border-red-500 shadow-sm' : 'bg-slate-900/90 text-slate-300 border-slate-800 hover:border-slate-700 hover:text-white' }}">
                    {{ __('pages/articles/tag.all') }}
                </a>

                @foreach(\App\Enums\CaseStatus::cases() as $statusOption)
                    @php
                        $isCurrent = $activeCaseStatus === $statusOption;
                    @endphp
                    <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['case_status' => $statusOption->value])) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all {{ $isCurrent ? 'ring-1 ring-white/20 shadow-sm ' . $statusOption->badgeClasses() : 'bg-slate-900/90 text-slate-400 border-slate-800 hover:border-slate-700 hover:text-slate-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        <span>{{ $statusOption->label() }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- شبكة المقالات المرتبطة بالوسم -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($articles as $article)
            @php
                $trans = $article->translations->firstWhere('locale', app()->getLocale())
                    ?? $article->translations->first();
            @endphp

            @if($trans)
                @php
                    $media = $article->getFirstMedia('featured_imgs') ?? $article->getFirstMedia('content_imgs');
                    $imageUrl = $media ? $media->getUrl('medium') : asset('images/default-article.jpg');
                    $catTrans = $article->category?->translations->firstWhere('locale', app()->getLocale())
                        ?? $article->category?->translations->first();
                    $excerpt = $trans->meta_description ?? $trans->description ?? '';
                    $cardCaseStatus = $article->case_status instanceof \App\Enums\CaseStatus
                        ? $article->case_status
                        : \App\Enums\CaseStatus::tryFrom((string) ($article->case_status ?? ''));
                @endphp

                <a href="{{ route('articles.show', ['id' => $trans->id, 'slug' => $trans->slug]) }}"
                   class="group relative bg-[#0f1526] border border-slate-800 hover:border-red-600/60 rounded-xl overflow-hidden shadow-lg transition-all duration-300 flex flex-col justify-between">

                    <div>
                        <!-- صورة المقال -->
                        <div class="relative h-40 w-full overflow-hidden bg-slate-950">
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $trans->title }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 ease-in-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0f1526] via-transparent to-transparent"></div>

                            <!-- شارات الفئة وحالة القضية أعلى اليسار -->
                            <div class="absolute top-3 left-3 z-10 flex flex-wrap items-center gap-1.5 max-w-[65%]">
                                @if($catTrans)
                                    <span class="bg-slate-950/85 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2 py-0.5 rounded-md truncate">
                                        {{ $catTrans->name }}
                                    </span>
                                @endif

                                @if($cardCaseStatus)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold border backdrop-blur-md {{ $cardCaseStatus->badgeClasses() }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        <span>{{ $cardCaseStatus->label() }}</span>
                                    </span>
                                @endif
                            </div>

                            <!-- شارة التاريخ أعلى اليمين -->
                            <span class="absolute top-3 right-3 z-10 bg-slate-950/85 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                                {{ $trans->created_at->translatedFormat('M j, Y') }}
                            </span>
                        </div>

                        <!-- شريط تقدم القراءة مباشرة أسفل الـ thumbnail -->
                        <x-reading-progress-bar type="article" :model="$article" />

                        <!-- محتوى البطاقة -->
                        <div class="p-4">
                            <h2 class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                                {{ $trans->title }}
                            </h2>
                            <p class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $excerpt ? Str::limit(strip_tags($excerpt), 120) : __('pages/articles/tag.no_description') }}
                            </p>
                        </div>
                    </div>

                    <!-- الشريط السفلي — موحّد مع بقية البطاقات -->
                    <div class="p-4 pt-3 border-t border-slate-850 flex items-center justify-between text-xs text-slate-400">
                        <span class="truncate max-w-[120px]">
                            ✍️ {{ $trans->author->name ?? $article->author->name ?? __('pages/articles/tag.default_author') }}
                        </span>

                        <span class="text-red-500 font-semibold flex items-center gap-1 shrink-0">
                            <span>{{ __('pages/articles/tag.read_article') }}</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </span>
                    </div>
                </a>
            @endif
        @empty
            <div class="col-span-full py-12 px-4 text-center bg-[#0f1526] border border-slate-800 rounded-xl space-y-3">
                <p class="text-sm text-gray-400">
                    {{ $activeCaseStatus ? __('pages/articles/tag.no_articles_for_status') : __('pages/articles/tag.no_articles_in_tag') }}
                </p>
                @if($activeCaseStatus)
                    <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['case_status' => null])) }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-red-400 border border-slate-800 transition-colors">
                        {{ __('pages/articles/tag.reset_filter') }}
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- الترقيم -->
    @if($articles->hasPages())
        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    @endif

</div>
@endsection