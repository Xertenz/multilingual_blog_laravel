@extends('layouts.main')
@php
    $selectedCategoryName = $selectedCategory
        ? ($selectedCategory->translations->first()?->name ?? $selectedCategory->label)
        : null;
@endphp

@section('title', $pageHeading . ($selectedCategoryName ? ' - ' . $selectedCategoryName : '') . ' - ' . config('app.name', 'Shadow Files'))

@section('meta_tags')
    <meta name="description" content="{{ $metaDescription }}">
@endsection

@section('content')
<div class="container mx-auto px-4 py-8">

    <!-- رأس الصفحة + شريط التنقل والفلترة -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl shadow-md mb-6 overflow-hidden">
        <div class="px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                    <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                        {{ $pageHeading }}
                    </h1>

                    @if($caseStatus)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $caseStatus->badgeClasses() }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            <span>{{ $caseStatus->label() }}</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border bg-slate-800/90 text-slate-200 border-slate-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            <span>{{ __('pages/articles/cases.all') }}</span>
                        </span>
                    @endif

                    @if($selectedCategoryName)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] bg-slate-900 text-red-400 border border-slate-800">
                            {{ $selectedCategoryName }}
                        </span>
                    @endif
                </div>

                <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                    {{ $pageDescription }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0 self-start md:self-center">
                <span class="inline-flex items-center px-2.5 py-1.5 bg-slate-900 text-gray-300 text-[11px] rounded-lg border border-slate-800">
                    {{ trans_choice('pages/articles/cases.cases_count', $articles->total(), ['count' => $articles->total()]) }}
                </span>

                <a href="{{ route('categories.index', ['section' => 'article']) }}"
                   class="inline-flex items-center px-2.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-gray-300 text-[11px] font-medium rounded-lg border border-slate-800 transition-colors">
                    {{ __('pages/articles/cases.all_categories') }}
                </a>
            </div>
        </div>

        <!-- شريط التنقل بين الحالات + فلتر الفئة -->
        <div class="bg-[#0a0f1f]/75 border-t border-slate-800/90 px-5 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('cases.status', array_filter(['status' => 'all', 'category_id' => $selectedCategory?->id])) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all {{ is_null($caseStatus) ? 'bg-red-600 text-white border-red-500 shadow-sm' : 'bg-slate-900/90 text-slate-400 border-slate-800 hover:border-slate-700 hover:text-slate-200' }}">
                    <span>{{ __('pages/articles/cases.all') }}</span>
                </a>

                @foreach(\App\Enums\CaseStatus::cases() as $statusOption)
                    @php
                        $isCurrent = $caseStatus === $statusOption;
                        $statusRouteParams = array_filter([
                            'status' => $statusOption->value,
                            'category_id' => $selectedCategory?->id,
                        ]);
                    @endphp
                    <a href="{{ route('cases.status', $statusRouteParams) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all {{ $isCurrent ? 'ring-1 ring-white/20 shadow-sm ' . $statusOption->badgeClasses() : 'bg-slate-900/90 text-slate-400 border-slate-800 hover:border-slate-700 hover:text-slate-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        <span>{{ $statusOption->label() }}</span>
                    </a>
                @endforeach
            </div>

            <!-- فلتر الفئة عبر category_id -->
            <form method="GET" action="{{ route('cases.status', ['status' => $statusParam]) }}" class="flex items-center gap-2">
                <label for="categoryFilter" class="text-xs font-semibold text-slate-400 shrink-0">
                    {{ __('pages/articles/cases.category') }}:
                </label>
                <select id="categoryFilter"
                        name="category_id"
                        onchange="this.form.submit()"
                        class="bg-slate-900 text-slate-200 text-xs font-medium rounded-lg border border-slate-800 focus:border-red-500 focus:ring-0 px-3 py-1.5">
                    <option value="">{{ __('pages/articles/cases.all_categories') }}</option>
                    @foreach($categories as $cat)
                        @php
                            $catLabel = $cat->translations->first()?->name ?? $cat->label;
                        @endphp
                        <option value="{{ $cat->id }}" {{ (int) ($selectedCategory?->id) === (int) $cat->id ? 'selected' : '' }}>
                            {{ $catLabel }}
                        </option>
                    @endforeach
                </select>

                @if($selectedCategory)
                    <a href="{{ route('cases.status', ['status' => $statusParam]) }}"
                       class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-red-400 border border-slate-800 transition-colors shrink-0">
                        {{ __('pages/articles/cases.reset') }}
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- شبكة القضايا -->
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
                    $cardCaseStatus = $article->case_status instanceof \App\Enums\CaseStatus
                        ? $article->case_status
                        : \App\Enums\CaseStatus::tryFrom((string) ($article->case_status ?? ''));
                    $excerpt = $trans->meta_description ?? $trans->description ?? '';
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

                            <!-- شارة الفئة أعلى اليسار -->
                            @if($catTrans)
                                <span class="absolute top-3 left-3 z-10 bg-slate-950/85 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg max-w-[60%] truncate">
                                    {{ $catTrans->name }}
                                </span>
                            @endif

                            <!-- شارة التاريخ أعلى اليمين -->
                            <span class="absolute top-3 right-3 z-10 bg-slate-950/85 backdrop-blur-md border border-slate-800 text-gray-300 text-[10px] px-2.5 py-1 rounded-lg">
                                {{ $trans->created_at->translatedFormat('M j, Y') }}
                            </span>

                            <!-- شارة حالة القضية عند عرض الكل -->
                            @if(is_null($caseStatus) && $cardCaseStatus)
                                <div class="absolute bottom-3 left-3 z-10">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold border backdrop-blur-md {{ $cardCaseStatus->badgeClasses() }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        <span>{{ $cardCaseStatus->label() }}</span>
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- محتوى البطاقة -->
                        <div class="p-4">
                            <h2 class="text-base font-bold text-gray-200 group-hover:text-red-500 transition-colors line-clamp-2">
                                {{ $trans->title }}
                            </h2>
                            <p class="text-xs text-gray-400 mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $excerpt ? Str::limit(strip_tags($excerpt), 120) : __('pages/articles/cases.no_description') }}
                            </p>
                        </div>
                    </div>

                    <!-- الشريط السفلي — موحّد مع بقية البطاقات -->
                    <div class="p-4 pt-3 border-t border-slate-850 flex items-center justify-between text-xs text-slate-400">
                        <span class="truncate max-w-[120px]">
                            ✍️ {{ $trans->author->name ?? $article->author->name ?? __('pages/articles/cases.default_author') }}
                        </span>

                        <span class="text-red-500 font-semibold flex items-center gap-1 shrink-0">
                            <span>{{ __('pages/articles/cases.read_article') }}</span>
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
                    {{ $selectedCategory ? __('pages/articles/cases.empty_status_and_category') : __('pages/articles/cases.empty_status') }}
                </p>
                @if($selectedCategory)
                    <a href="{{ route('cases.status', ['status' => $statusParam]) }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-red-400 border border-slate-800 transition-colors">
                        {{ __('pages/articles/cases.show_all_categories') }}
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