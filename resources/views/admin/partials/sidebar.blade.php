{{-- resources/views/admin/partials/sidebar.blade.php --}}
<aside id="admin-sidebar" class="admin-sidebar-scroll bg-gradient-to-b from-slate-900 to-slate-800 text-white fixed top-0 start-0 overscroll-contain z-30">

    {{-- Logo, Toggle Button & Home Link --}}
    <div class="p-4 border-b border-slate-700">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="min-w-0 sidebar-label">
                    <h1 class="text-lg font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent truncate">
                        {{ __('pages/admin/sidebar.admin_panel') }}
                    </h1>
                    <p class="text-xs text-slate-400 mt-0.5 truncate">{{ __('pages/admin/sidebar.content_management') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-1 shrink-0">
                <a href="{{ url('/') }}" target="_blank" title="{{ __('pages/admin/sidebar.view_website') }}"
                   class="sidebar-collapse-extra bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white p-2 rounded-xl transition-all border border-slate-700/60 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>

                {{-- الزر العلوي داخل header الشريط --}}
                <button type="button"
                        id="admin-sidebar-toggle-top"
                        onclick="toggleAdminSidebar()"
                        title="{{ __('pages/admin/sidebar.collapse_sidebar') }}"
                        aria-label="{{ __('pages/admin/sidebar.collapse_sidebar') }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white p-2 rounded-xl transition-all border border-slate-700/60 flex items-center justify-center shrink-0 cursor-pointer">
                    <svg class="w-4 h-4 sidebar-toggle-icon transition-transform duration-200 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="mt-4 flex items-center gap-3 bg-slate-800/50 p-2.5 rounded-xl">
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center shrink-0">
                <span class="text-sm font-bold">{{ auth()->user()->initials ?? __('pages/admin/sidebar.default_initials') }}</span>
            </div>
            <div class="flex-1 min-w-0 sidebar-label">
                <p class="text-sm font-medium truncate">{{ auth()->user()->name ?? __('pages/admin/sidebar.default_user_name') }}</p>
                <p class="text-xs text-slate-400 truncate">{{ auth()->user()->getRoleNames()->first() ?? __('pages/admin/sidebar.default_role') }}</p>
            </div>
        </div>

    </div>

    {{-- Navigation --}}
    <nav class="p-3">
        <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-2 sidebar-section-title">
            {{ __('pages/admin/sidebar.main_menu') }}
        </div>

        {{-- Dashboard Link (Top Priority) --}}
        <ul class="space-y-1 mb-5">
            <li>
                <a href="{{ route('dashboard') }}"
                   title="{{ __('pages/admin/sidebar.dashboard') }}"
                   class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                          {{ request()->routeIs('dashboard')
                             ? 'bg-gradient-to-r from-blue-600/25 to-indigo-600/25 text-white shadow-sm'
                             : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <span class="sidebar-label flex-1 text-sm font-semibold truncate">{{ __('pages/admin/sidebar.dashboard') }}</span>
                </a>
            </li>
        </ul>

        {{-- =====================================================================
             UNIFIED CATEGORIES & TAGS SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor')
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.taxonomy') }}
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.categories.index') }}"
                       title="{{ __('pages/admin/sidebar.all_categories') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.categories.*')
                                 ? 'bg-gradient-to-r from-indigo-600/20 to-purple-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_categories') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Category::count() }}
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.tags.index') }}"
                       title="{{ __('pages/admin/sidebar.all_tags') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.tags.*')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20l6.5-6.5A2.5 2.5 0 0012 10a2.5 2.5 0 00-3.5 0L2 16.5V20h4zM21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_tags') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Tag::count() }}
                        </span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="border-t border-slate-700 my-3"></div>
        @endhasanyrole

        {{-- =====================================================================
             ARTICLES SECTION
             ===================================================================== --}}
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.articles') }}
            </div>

            <ul class="space-y-1">
                {{-- All Articles --}}
                <li>
                    <a href="{{ route('admin.articles.index') }}"
                       title="{{ __('pages/admin/sidebar.all_articles') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.articles.index')
                                 ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_articles') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Article::count() }}
                        </span>
                    </a>
                </li>

                {{-- Map Locations --}}
                <li>
                    <a href="{{ route('admin.locations.index') }}"
                       title="{{ __('pages/admin/sidebar.map_locations') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.locations.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 truncate">{{ __('pages/admin/sidebar.map_locations') }}</span>
                    </a>
                </li>

                {{-- Article Timelines --}}
                <li>
                    <a href="{{ route('admin.timelines.index') }}"
                       title="{{ __('pages/admin/sidebar.timeline') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.timelines.*')
                                 ? 'bg-gradient-to-r from-indigo-600/20 to-blue-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.timeline') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Timeline::count() }}
                        </span>
                    </a>
                </li>

                {{-- Pending Articles --}}
                @hasanyrole('super-admin|editor')
                <li>
                    <a href="{{ route('admin.articles.pending') }}"
                       title="{{ __('pages/admin/sidebar.pending_articles') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.articles.pending')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.pending_articles') }}</span>
                        <span class="sidebar-badge bg-amber-500/20 text-amber-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\Article::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
                @endhasanyrole

                {{-- Pending Article Translations --}}
                @hasanyrole('super-admin|editor')
                <li>
                    <a href="{{ route('admin.articles-trans.pending') }}"
                    title="Pending Translations"
                    class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                            {{ request()->routeIs('admin.articles-trans.pending')
                                ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">Pending Translations</span>
                        <span class="sidebar-badge bg-orange-500/20 text-orange-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\ArticleTranslation::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
                @endhasanyrole
            </ul>
        </div>

        {{-- =====================================================================
             BOOKS SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor|writer')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.books') }}
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.books.index') }}"
                       title="{{ __('pages/admin/sidebar.all_books') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.books.index')
                                 ? 'bg-gradient-to-r from-red-600/20 to-rose-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_books') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Book::count() }}
                        </span>
                    </a>
                </li>

                @hasanyrole('super-admin|editor')
                <li>
                    <a href="{{ route('admin.books.pending') }}"
                       title="Pending Books"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.books.pending')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">Pending Books</span>
                        <span class="sidebar-badge bg-amber-500/20 text-amber-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\Book::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.books-trans.pending') }}"
                       title="Pending Translations"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.books-trans.pending')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">Pending Translations</span>
                        <span class="sidebar-badge bg-orange-500/20 text-orange-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\BookTranslation::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
                @endhasanyrole
            </ul>
        </div>
        @endhasanyrole

        {{-- =====================================================================
             MEDIA SUMMARIES SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor|writer')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.media_summaries') }}
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.media-summaries.index') }}"
                       title="{{ __('pages/admin/sidebar.all_media_summaries') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.media-summaries.*')
                                 ? 'bg-gradient-to-r from-indigo-600/20 to-blue-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_media_summaries') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\MediaSummary::count() }}
                        </span>
                    </a>
                </li>
                {{-- Pending Media Summaries --}}
                @hasanyrole('super-admin|editor')
                <li>
                    <a href="{{ route('admin.media-summaries.pending') }}"
                       title="{{ __('pages/admin/sidebar.pending_media_summaries') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.media-summaries.pending')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.pending_media_summaries') }}</span>
                        <span class="sidebar-badge bg-amber-500/20 text-amber-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\MediaSummary::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>

                {{-- Pending Media Summary Translations --}}
                <li>
                    <a href="{{ route('admin.media-summaries.pending-translations') }}"
                       title="{{ __('pages/admin/sidebar.pending_translations') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.media-summaries.pending-translations')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.pending_translations') }}</span>
                        <span class="sidebar-badge bg-orange-500/20 text-orange-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\MediaSummaryTranslation::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
                @endhasanyrole
            </ul>
        </div>
        @endhasanyrole

        {{-- =====================================================================
             GAMES SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor|writer')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.games') }}
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.games.index') }}"
                       title="{{ __('pages/admin/sidebar.all_games') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.games.index')
                                 ? 'bg-gradient-to-r from-emerald-600/20 to-teal-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_games') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Game::count() }}
                        </span>
                    </a>
                </li>

                @hasanyrole('super-admin|editor')
                <li>
                    <a href="{{ route('admin.games.pending') }}"
                       title="{{ __('pages/admin/sidebar.pending_games') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.games.pending')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.pending_games') }}</span>
                        <span class="sidebar-badge bg-amber-500/20 text-amber-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\Game::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.games.pending-translations') }}"
                       title="{{ __('pages/admin/sidebar.pending_translations') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.games.pending-translations')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.pending_translations') }}</span>
                        <span class="sidebar-badge bg-orange-500/20 text-orange-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\GameTranslation::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
                @endhasanyrole
            </ul>
        </div>
        @endhasanyrole

        {{-- =====================================================================
             STORIES & NOVELS SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                Stories &amp; Novels
            </div>

            <ul class="space-y-1">
                {{-- All Stories --}}
                <li>
                    <a href="{{ route('admin.stories.index') }}"
                       title="All Stories"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.stories.index') || request()->routeIs('admin.stories.show')
                                 ? 'bg-gradient-to-r from-indigo-600/20 to-purple-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">All Stories</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Story::count() }}
                        </span>
                    </a>
                </li>

                {{-- Pending Stories --}}
                <li>
                    <a href="{{ route('admin.stories.index', ['status' => 'pending']) }}"
                       title="Pending Stories"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.stories.index') && request()->query('status') === 'pending'
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">Pending Stories</span>
                        <span class="sidebar-badge bg-amber-500/20 text-amber-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\Story::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
            </ul>
        </div>
        @endhasanyrole

        {{-- =====================================================================
             COMMUNITY SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.community_cases') }}
            </div>

            <ul class="space-y-1">
                {{-- All Community Cases --}}
                <li>
                    <a href="{{ route('admin.community-cases.index') }}"
                       title="{{ __('pages/admin/sidebar.all_community_cases') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.community-cases.*')
                                 ? 'bg-gradient-to-r from-red-600/20 to-orange-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_community_cases') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\CommunityCase::count() }}
                        </span>
                    </a>
                </li>

                {{-- Case Suggestions --}}
                <li>
                    <a href="{{ route('admin.suggestions.index') }}"
                       title="{{ __('pages/admin/sidebar.case_suggestions') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.suggestions.*')
                                 ? 'bg-gradient-to-r from-red-600/20 to-orange-600/25 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.case_suggestions') }}</span>
                        <span class="sidebar-badge bg-red-500/20 text-red-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\Suggestion::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>

                {{-- Case Moderation --}}
                <li>
                    <a href="{{ route('admin.cases.moderation') }}"
                       title="{{ __('pages/admin/sidebar.case_moderation') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.cases.moderation')
                                 ? 'bg-gradient-to-r from-rose-600/20 to-red-600/25 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.case_moderation') }}</span>
                        <span class="sidebar-badge bg-rose-500/20 text-rose-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\CommunityCase::where('moderation_status', 'pending')->count() }}
                        </span>
                    </a>
                </li>

                {{-- Reports Moderation --}}
                <li>
                    <a href="{{ route('admin.reports.index') }}"
                       title="{{ __('pages/admin/sidebar.reports_moderation') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.reports.*')
                                 ? 'bg-gradient-to-r from-amber-600/20 to-orange-600/25 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.reports_moderation') }}</span>
                        <span class="sidebar-badge bg-amber-500/20 text-amber-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                            {{ \App\Models\Report::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
            </ul>
        </div>
        @endhasanyrole

        {{-- =====================================================================
             SERIES SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.series') }}
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.series.index') }}"
                       title="{{ __('pages/admin/sidebar.all_series') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.series.*')
                                 ? 'bg-gradient-to-r from-indigo-600/20 to-purple-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_series') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\Series::count() }}
                        </span>
                    </a>
                </li>
            </ul>
        </div>
        @endhasanyrole

        {{-- =====================================================================
             CONTACT MESSAGES SECTION
             ===================================================================== --}}
        @hasanyrole('super-admin|editor')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.support') }}
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.contact-messages.index') }}"
                       title="{{ __('pages/admin/sidebar.contact_messages') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.contact-messages.*')
                                 ? 'bg-gradient-to-r from-indigo-600/20 to-blue-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.contact_messages') }}</span>
                        @php $unreadContactCount = \App\Models\ContactMessage::where('status', 'unread')->count(); @endphp
                        @if($unreadContactCount > 0)
                            <span class="sidebar-badge bg-amber-500/20 text-amber-400 text-xs px-2 py-0.5 rounded-full font-semibold">
                                {{ $unreadContactCount }}
                            </span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
        @endhasanyrole

        {{-- =====================================================================
             USERS SECTION
             ===================================================================== --}}
        @role('super-admin')
        <div class="border-t border-slate-700 my-3"></div>
        <div class="mb-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2 px-2 sidebar-section-title">
                {{ __('pages/admin/sidebar.users') }}
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.users.index') }}"
                       title="{{ __('pages/admin/sidebar.all_users') }}"
                       class="sidebar-nav-item flex items-center px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('admin.users.*')
                                 ? 'bg-gradient-to-r from-blue-600/20 to-purple-600/20 text-white'
                                 : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                        <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                        </div>
                        <span class="sidebar-label flex-1 text-sm font-medium truncate">{{ __('pages/admin/sidebar.all_users') }}</span>
                        <span class="sidebar-badge bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full">
                            {{ \App\Models\User::count() }}
                        </span>
                    </a>
                </li>
            </ul>
        </div>
        @endrole

        {{-- Bottom Collapse Button --}}
        <div class="border-t border-slate-700 mt-4 pt-3">
            <button type="button"
                    id="admin-sidebar-toggle-bottom"
                    onclick="toggleAdminSidebar()"
                    title="{{ __('pages/admin/sidebar.collapse_sidebar') }}"
                    class="sidebar-nav-item w-full flex items-center px-3 py-2.5 text-slate-300 hover:bg-slate-700/50 hover:text-white rounded-lg transition-all duration-200 cursor-pointer">
                <div class="sidebar-nav-icon-box w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center me-3 shrink-0">
                    <svg class="w-4 h-4 text-slate-400 sidebar-toggle-icon transition-transform duration-200 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                    </svg>
                </div>
                <span id="admin-sidebar-toggle-label" class="sidebar-label flex-1 text-start text-sm font-medium truncate">
                    {{ __('pages/admin/sidebar.collapse_sidebar') }}
                </span>
            </button>
        </div>

        {{-- Logout --}}
        <div class="border-t border-slate-700 mt-3 pt-3">
            <form method="POST" action="{{route('logout')}}">
                @csrf
                <button type="submit"
                        title="{{ __('pages/admin/sidebar.logout') }}"
                        class="sidebar-nav-item w-full flex items-center px-3 py-2.5 text-slate-300 hover:bg-red-600/20 hover:text-red-400 rounded-lg transition cursor-pointer">
                    <div class="sidebar-nav-icon-box w-8 h-8 rounded-lg flex items-center justify-center me-3 shrink-0">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </div>
                    <span class="sidebar-label flex-1 text-start text-sm font-medium truncate">{{ __('pages/admin/sidebar.logout') }}</span>
                </button>
            </form>
        </div>
    </nav>
</aside>