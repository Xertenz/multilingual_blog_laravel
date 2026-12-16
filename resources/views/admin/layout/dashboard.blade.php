@extends('layouts.admin.master')

@section('title', __('pages/admin/dashboard.page_title'))

@section('content')
    @php
        $user = auth()->user();
        $isAdminOrEditor = $user && $user->hasAnyRole(['super-admin', 'editor']);
        $isSuperAdmin = $user && $user->hasRole('super-admin');
        $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);

        $articlesCount = class_exists(\App\Models\Article::class) ? \App\Models\Article::count() : 0;
        $pendingArticlesCount = class_exists(\App\Models\Article::class) ? \App\Models\Article::where('status', 'pending')->count() : 0;
        $booksCount = class_exists(\App\Models\Book::class) ? \App\Models\Book::count() : 0;
        $gamesCount = class_exists(\App\Models\Game::class) ? \App\Models\Game::count() : 0;
        $mediaCount = class_exists(\App\Models\MediaSummary::class) ? \App\Models\MediaSummary::count() : 0;
        $seriesCount = class_exists(\App\Models\Series::class) ? \App\Models\Series::count() : 0;

        $communityCasesCount = class_exists(\App\Models\CommunityCase::class) ? \App\Models\CommunityCase::count() : 0;
        $pendingCasesCount = class_exists(\App\Models\CommunityCase::class) ? \App\Models\CommunityCase::where('moderation_status', 'pending')->count() : 0;
        $pendingSuggestionsCount = class_exists(\App\Models\Suggestion::class) ? \App\Models\Suggestion::where('status', 'pending')->count() : 0;
        $pendingReportsCount = class_exists(\App\Models\Report::class) ? \App\Models\Report::where('status', 'pending')->count() : 0;
        $usersCount = class_exists(\App\Models\User::class) ? \App\Models\User::count() : 0;

        $pendingCases = ($isAdminOrEditor && class_exists(\App\Models\CommunityCase::class))
            ? \App\Models\CommunityCase::where('moderation_status', 'pending')
                ->with(['user', 'category.translations'])
                ->latest()
                ->take(5)
                ->get()
            : collect();
    @endphp

    <div class="space-y-6">

        {{-- رأس لوحة التحكم --}}
        <div class="bg-gradient-to-e from-slate-900 via-slate-900 to-slate-800 border border-slate-800 rounded-2xl p-6 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-sm bg-rose-500 shrink-0"></span>
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                        {{ __('pages/admin/dashboard.page_title') }}
                    </h1>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                        {{ $user?->getRoleNames()->first() ?? __('pages/admin/dashboard.default_role') }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-400 mt-1.5">
                    {{ __('pages/admin/dashboard.welcome_subtitle', ['name' => $user?->name ?? __('pages/admin/dashboard.default_admin_name')]) }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if($isAdminOrEditor && \Illuminate\Support\Facades\Route::has('admin.articles.create'))
                    <a href="{{ route('admin.articles.create') }}"
                       class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5">
                        <span>+</span>
                        <span>{{ __('pages/admin/dashboard.create_article') }}</span>
                    </a>
                @endif

                <a href="{{ url('/') }}" target="_blank"
                   class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold transition inline-flex items-center gap-1.5">
                    <span>{{ __('pages/admin/dashboard.view_site') }}</span>
                    <span>&#8599;</span>
                </a>
            </div>
        </div>

        {{-- بطاقات الإحصائيات الرئيسية --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- المقالات --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-blue-300 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('pages/admin/dashboard.articles') }}</span>
                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">📄</span>
                </div>
                <div class="mt-3 flex items-baseline justify-between gap-2">
                    <span class="text-2xl font-bold text-slate-800">{{ number_format($articlesCount) }}</span>
                    @if($isAdminOrEditor && \Illuminate\Support\Facades\Route::has('admin.articles.pending'))
                        <a href="{{ route('admin.articles.pending') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">
                            {{ $pendingArticlesCount }} {{ __('pages/admin/dashboard.pending') }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- قضايا المجتمع والمراجعة --}}
            @if($isAdminOrEditor)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-rose-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('pages/admin/dashboard.community_cases') }}</span>
                        <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">🕵️</span>
                    </div>
                    <div class="mt-3 flex items-baseline justify-between gap-2">
                        <span class="text-2xl font-bold text-slate-800">{{ number_format($communityCasesCount) }}</span>
                        @if(\Illuminate\Support\Facades\Route::has('admin.cases.moderation'))
                            <a href="{{ route('admin.cases.moderation') }}" class="text-xs font-semibold text-rose-600 hover:text-rose-700">
                                {{ $pendingCasesCount }} {{ __('pages/admin/dashboard.pending') }}
                            </a>
                        @endif
                    </div>
                </div>

                {{-- الاقتراحات والبلاغات --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-amber-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('pages/admin/dashboard.moderation_queue') }}</span>
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold">⚠️</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2 text-xs font-semibold">
                        @if(\Illuminate\Support\Facades\Route::has('admin.suggestions.index'))
                            <a href="{{ route('admin.suggestions.index') }}" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200">
                                {{ __('pages/admin/dashboard.suggestions') }}: {{ $pendingSuggestionsCount }}
                            </a>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('admin.reports.index'))
                            <a href="{{ route('admin.reports.index') }}" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200">
                                {{ __('pages/admin/dashboard.reports') }}: {{ $pendingReportsCount }}
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- مكتبة المحتوى (كتب / ألعاب / وسائط) --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-indigo-300 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('pages/admin/dashboard.media_and_library') }}</span>
                    <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold">🎬</span>
                </div>
                <div class="mt-3 flex items-center justify-between gap-2 text-xs text-slate-700">
                    <span>{{ __('pages/admin/dashboard.books') }}: <strong>{{ $booksCount }}</strong></span>
                    <span>{{ __('pages/admin/dashboard.games') }}: <strong>{{ $gamesCount }}</strong></span>
                    <span>{{ __('pages/admin/dashboard.media') }}: <strong>{{ $mediaCount }}</strong></span>
                </div>
            </div>
        </div>

        {{-- الوصول السريع لأقسام الإدارة --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800">{{ __('pages/admin/dashboard.quick_navigation') }}</h2>
                    <p class="text-xs text-slate-500">{{ __('pages/admin/dashboard.quick_navigation_subtitle') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @if(\Illuminate\Support\Facades\Route::has('admin.articles.index'))
                    <a href="{{ route('admin.articles.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-blue-400 hover:bg-blue-50/40 transition flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-slate-800">{{ __('pages/admin/dashboard.all_articles') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('pages/admin/dashboard.all_articles_desc') }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700 shrink-0">{{ $articlesCount }}</span>
                    </a>
                @endif

                @if(\Illuminate\Support\Facades\Route::has('admin.media-summaries.index'))
                    <a href="{{ route('admin.media-summaries.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/40 transition flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-slate-800">{{ __('pages/admin/dashboard.media_summaries') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('pages/admin/dashboard.media_summaries_desc') }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700 shrink-0">{{ $mediaCount }}</span>
                    </a>
                @endif

                @if($isAdminOrEditor && \Illuminate\Support\Facades\Route::has('admin.books.index'))
                    <a href="{{ route('admin.books.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-rose-400 hover:bg-rose-50/40 transition flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-slate-800">{{ __('pages/admin/dashboard.all_books') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('pages/admin/dashboard.all_books_desc') }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700 shrink-0">{{ $booksCount }}</span>
                    </a>
                @endif

                @if($isAdminOrEditor && \Illuminate\Support\Facades\Route::has('admin.games.index'))
                    <a href="{{ route('admin.games.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 transition flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-slate-800">{{ __('pages/admin/dashboard.all_games') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('pages/admin/dashboard.all_games_desc') }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700 shrink-0">{{ $gamesCount }}</span>
                    </a>
                @endif

                @if($isAdminOrEditor && \Illuminate\Support\Facades\Route::has('admin.series.index'))
                    <a href="{{ route('admin.series.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-purple-400 hover:bg-purple-50/40 transition flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-slate-800">{{ __('pages/admin/dashboard.all_series') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('pages/admin/dashboard.all_series_desc') }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700 shrink-0">{{ $seriesCount }}</span>
                    </a>
                @endif

                @if($isSuperAdmin && \Illuminate\Support\Facades\Route::has('admin.users.index'))
                    <a href="{{ route('admin.users.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-slate-400 hover:bg-slate-50 transition flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-slate-800">{{ __('pages/admin/dashboard.all_users') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('pages/admin/dashboard.all_users_desc') }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 text-slate-700 shrink-0">{{ $usersCount }}</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- أحدث قضايا المجتمع بانتظار المراجعة (للإدارة والمحررين) --}}
        @if($isAdminOrEditor)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">{{ __('pages/admin/dashboard.pending_community_cases') }}</h2>
                        <p class="text-xs text-slate-500">{{ __('pages/admin/dashboard.pending_community_cases_subtitle') }}</p>
                    </div>
                    @if(\Illuminate\Support\Facades\Route::has('admin.cases.moderation'))
                        <a href="{{ route('admin.cases.moderation') }}" class="text-xs font-semibold text-rose-600 hover:text-rose-700 whitespace-nowrap">
                            {{ __('pages/admin/dashboard.review_all') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}
                        </a>
                    @endif
                </div>

                @if($pendingCases->isNotEmpty())
                    <div class="divide-y divide-slate-100">
                        @foreach($pendingCases as $pCase)
                            @php
                                $catTrans = $pCase->category?->translations->firstWhere('locale', app()->getLocale())
                                    ?? $pCase->category?->translations->first();
                            @endphp
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $pCase->title }}</p>
                                    <div class="text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                                        <span>{{ $catTrans->name ?? ($pCase->category?->label ?? __('pages/admin/dashboard.general')) }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $pCase->user?->name ?? __('pages/admin/dashboard.member') }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $pCase->created_at?->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 self-start sm:self-center shrink-0">
                                    {{ __('pages/admin/dashboard.pending') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 rounded-xl border border-dashed border-slate-200 text-xs text-slate-500">
                        {{ __('pages/admin/dashboard.no_pending_community_cases') }}
                    </div>
                @endif
            </div>
        @endif

    </div>
@endsection