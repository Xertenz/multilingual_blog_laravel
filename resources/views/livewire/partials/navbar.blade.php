<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\Category;

new class extends Component {
    public $notifications = [];
    public $hasMoreNotifications = false;
    public $notificationsPage = 1;
    public $unreadNotificationsCount = 0;

    // التحكم بالـ Modal الخاص بالإشعار
    public $showSuggestionModal = false;
    public $modalMessage = '';
    public $activeNotificationId = null;

    public array $navSections = [];

    public function openSuggestionModal($message, $notificationId)
    {
        $this->modalMessage = $message;
        $this->activeNotificationId = $notificationId;
        $this->showSuggestionModal = true;
    }

    public function closeAndMarkAsRead()
    {
        if ($this->activeNotificationId) {
            $notification = DatabaseNotification::find($this->activeNotificationId);
            if ($notification) {
                $notification->markAsRead();
            }
        }

        $this->showSuggestionModal = false;
        $this->modalMessage = '';
        $this->activeNotificationId = null;

        $this->loadNotificationsData();
    }

    public function mount()
    {
        $this->loadCategories();
        $this->loadNotificationsData();
    }

    public function loadCategories()
    {
        $currentLocale = LaravelLocalization::getCurrentLocale();
        $sectionsConfig = [
            'article' => [
                'label' => __('components/navbar.articles'),
                'show_route' => 'article-categories.show',
                'index_route' => 'article-categories.index',
            ],
            'book' => [
                'label' => __('components/navbar.books'),
                'show_route' => 'book-categories.show',
                'index_route' => 'book-categories.index',
            ],
            'game' => [
                'label' => __('components/navbar.games'),
                'show_route' => 'game-categories.show',
                'index_route' => 'game-categories.index',
            ],
            'media_summary' => [
                'label' => __('components/navbar.media_summaries'),
                'show_route' => 'media-summary-categories.show',
                'index_route' => 'media-summary-categories.index',
            ],
        ];

        $categories = Category::whereIn('section', array_keys($sectionsConfig))
            ->where('is_active', true)
            ->whereHas('translations', function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            })
            ->with(['translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            }])
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section');

        $grouped = [];

        foreach ($sectionsConfig as $sectionKey => $meta) {
            $items = ($categories->get($sectionKey) ?? collect())
                ->map(function ($category) use ($meta) {
                    $trans = $category->translations->first();
                    if (!$trans) {
                        return null;
                    }

                    return [
                        'id' => $trans->id,
                        'slug' => $trans->slug,
                        'name' => $trans->name ?? $category->label,
                        'url' => route($meta['show_route'], [
                            'id' => $trans->id,
                            'slug' => $trans->slug,
                        ]),
                    ];
                })
                ->filter()
                ->values()
                ->all();

            $grouped[$sectionKey] = [
                'label' => $meta['label'],
                'index_url' => route($meta['index_route']),
                'items' => $items,
            ];
        }

        $this->navSections = $grouped;
    }

    public function loadNotificationsData()
    {
        if (!Auth::check()) {
            return;
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $this->unreadNotificationsCount = $user->notifications()
            ->where('created_at', '>', $user->notifications_last_read_at ?? '2000-01-01')
            ->count();

        $paginator = $user->notifications()
            ->latest()
            ->paginate(5, ['*'], 'notif_page', $this->notificationsPage);

        $this->notifications = $paginator->items();
        $this->hasMoreNotifications = $paginator->hasMorePages();
    }

    public function loadMoreNotifications()
    {
        if (!Auth::check()) {
            return;
        }

        $this->notificationsPage++;

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $paginator = $user->notifications()
            ->latest()
            ->paginate(5, ['*'], 'notif_page', $this->notificationsPage);

        $this->notifications = array_merge($this->notifications, $paginator->items());
        $this->hasMoreNotifications = $paginator->hasMorePages();
    }

    public function markNotificationsAsRead()
    {
        if (!Auth::check()) return;

        $user = Auth::user();
        $user->update([
            'notifications_last_read_at' => now(),
        ]);

        $this->unreadNotificationsCount = 0;
    }
}

?>

<div>
    <div class="sticky top-0 z-40 w-full" x-data="{ mobileMenuOpen: false }">
        <nav class="bg-[#0a0f1f]/90 backdrop-blur-md border-b border-gray-800 transition-all duration-300">
            <div class="container mx-auto px-2 min-[375px]:px-4">
                <div class="flex justify-between items-center h-16 gap-1 min-[375px]:gap-2 sm:gap-3">

                    <!-- القسم الأيسر: الشعار والقائمة الأساسية -->
                    <div class="left flex items-center gap-1.5 min-[375px]:gap-2 lg:gap-4 flex-shrink-0">
                        <!-- زر القائمة المنسدلة للجوال والأجهزة اللوحية -->
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden flex items-center justify-center p-1.5 min-[375px]:p-2 rounded-lg bg-slate-950 border border-slate-800 text-gray-400 hover:text-white transition flex-shrink-0">
                            <svg class="w-4 h-4 min-[375px]:w-5 min-[375px]:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Logo -->
                        <a href="{{ url('/') }}" class="flex items-center group flex-shrink-0">
                            <img src="{{ asset('images/default-logo.png') }}"
                                alt="{{ __('components/navbar.brand_name') }}"
                                class="h-9 w-auto rounded-lg object-contain border border-slate-800 group-hover:border-red-600/60 transition">
                        </a>

                        <!-- القائمة الرئيسية للشاشات الكبيرة فقط (lg فما فوق) -->
                        <div class="hidden lg:flex items-center space-x-1 rtl:space-x-reverse">

                            <!-- 1. قائمة التصنيفات المنظمة حسب القسم (Categories) -->
                            <div class="relative" x-data="{ open: false }" @mouseleave="open = false">
                                <button @mouseenter="open = true" @click="open = !open" type="button" class="flex items-center gap-1 text-gray-300 hover:text-red-500 hover:bg-slate-900/50 px-2.5 py-1.5 rounded-lg transition-all text-xs font-medium">
                                    <span>{{ __('components/navbar.categories') }}</span>
                                    <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute left-0 rtl:right-0 rtl:left-auto top-full pt-2 w-72 bg-[#0f1526] border border-slate-800 rounded-xl shadow-2xl shadow-black/90 z-50" x-cloak>
                                    <div class="categories-scroll-container p-2.5 space-y-3 max-h-96 overflow-y-auto">
                                        <!-- رابط صفحة عرض جميع فئات الأقسام -->
                                        <a href="{{ route('categories.index') }}"
                                        class="flex items-center justify-between px-3 py-2 text-xs font-bold text-red-400 hover:text-red-300 bg-red-950/25 hover:bg-red-950/45 border border-red-900/30 rounded-lg transition">
                                            <span class="flex items-center gap-1.5">
                                                <span>📁</span>
                                                <span>{{ __('components/navbar.view_all_categories') }}</span>
                                            </span>
                                            <span>&rarr;</span>
                                        </a>
                                        @forelse($navSections as $sectionKey => $section)
                                            <div class="{{ !$loop->first ? 'pt-2 border-t border-slate-800/70' : '' }}">
                                                <div class="flex items-center justify-between px-2.5 py-1 mb-1">
                                                    <span class="text-[11px] font-bold uppercase tracking-wider text-red-400">
                                                        {{ $section['label'] }}
                                                    </span>
                                                    <a href="{{ $section['index_url'] }}"
                                                       class="text-[10px] font-semibold text-slate-400 hover:text-white transition">
                                                        {{ __('components/navbar.all') }} &rarr;
                                                    </a>
                                                </div>

                                                @if(!empty($section['items']))
                                                    <div class="space-y-0.5">
                                                        @foreach($section['items'] as $cat)
                                                            <a href="{{ $cat['url'] }}"
                                                               class="block px-3 py-1.5 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white rounded-lg transition truncate">
                                                                {{ $cat['name'] }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="block px-3 py-1 text-[11px] text-gray-500">
                                                        {{ __('components/navbar.no_categories_found') }}
                                                    </span>
                                                @endif
                                            </div>
                                        @empty
                                            <span class="block px-3 py-2 text-xs text-gray-500 text-center">
                                                {{ __('components/navbar.no_categories_found') }}
                                            </span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <!-- 2. قائمة استكشاف الأقسام الأخرى (Explore Dropdown) -->
                            <div class="relative" x-data="{ open: false }" @mouseleave="open = false">
                                <button @mouseenter="open = true" @click="open = !open" type="button" class="flex items-center gap-1 text-gray-300 hover:text-red-500 hover:bg-slate-900/50 px-2.5 py-1.5 rounded-lg transition-all text-xs font-medium">
                                    <span>{{ __('components/navbar.explore') }}</span>
                                    <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute left-0 rtl:right-0 rtl:left-auto top-full pt-2 w-48 bg-[#0f1526] border border-slate-800 rounded-xl shadow-2xl shadow-black/90 z-50" x-cloak>
                                    <div class="p-2 space-y-1">
                                        <a href="{{ route('suggestions.index') }}" class="block px-3 py-2 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white rounded-lg transition">
                                            {{ __('components/navbar.suggestions') }}
                                        </a>
                                        <a href="{{ route('community.cases.index') }}" class="block px-3 py-2 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white rounded-lg transition">
                                            {{ __('components/navbar.community') }}
                                        </a>
                                        <a href="{{ route('books.index') }}" class="block px-3 py-2 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white rounded-lg transition">
                                            {{ __('components/navbar.books') }}
                                        </a>
                                        <a href="{{ route('media-summaries.index') }}" class="block px-3 py-2 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white rounded-lg transition">
                                            {{ __('components/navbar.media_summaries') }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Article -->
                            <a href="{{ route('articles.index') }}" class="flex items-center gap-1 text-gray-300 hover:text-red-500 hover:bg-slate-900/50 px-2.5 py-1.5 rounded-lg transition-all text-xs font-medium">
                                📰 {{ __('components/navbar.articles') }}
                            </a>

                            <!-- 3. رابط الألعاب الأساسي (Games) -->
                            <a href="{{ route('games.index') }}" class="flex items-center gap-1 text-gray-300 hover:text-red-500 hover:bg-slate-900/50 px-2.5 py-1.5 rounded-lg transition-all text-xs font-medium">
                                🎮 {{ __('components/navbar.games') }}
                            </a>

                            <!-- رابط القصص والروايات (Stories) -->
                            <a href="{{ route('stories.index') }}" class="flex items-center gap-1 text-gray-300 hover:text-red-500 hover:bg-slate-900/50 px-2.5 py-1.5 rounded-lg transition-all text-xs font-medium">
                                📖 {{ __('components/navbar.stories') }}
                            </a>

                            <!-- 4. خريطة القضايا -->
                            <a href="{{ route('map') }}" class="flex items-center gap-1 text-gray-300 hover:text-red-500 hover:bg-slate-900/50 px-2.5 py-1.5 rounded-lg transition-all text-xs font-medium">
                                🗺️ {{ __('components/navbar.map') }}
                            </a>

                            <!-- 5. عن الموقع -->
                            <a href="{{ route('about') }}" class="flex items-center gap-1 text-gray-300 hover:text-red-500 hover:bg-slate-900/50 px-2.5 py-1.5 rounded-lg transition-all text-xs font-medium">
                                {{ __('components/navbar.about') }}
                            </a>

                        </div>

                    </div>

                    <!-- حقل البحث للشاشات المتوسطة والكبيرة -->
                    <div class="hidden sm:block flex-1 max-w-[160px] md:max-w-[200px] lg:max-w-xs mx-2">
                        <form action="{{ route('search') }}" method="GET" class="relative">
                            <input
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="{{ __('components/navbar.search_placeholder') }}"
                                class="w-full bg-slate-900/90 border border-slate-800 text-gray-200 placeholder-gray-500 text-xs rounded-md ltr:pl-8 ltr:pr-3 rtl:pr-8 rtl:pl-3 py-1.5 focus:outline-none focus:border-red-600/60 focus:ring-1 focus:ring-red-600/50 transition duration-200"
                                required
                            />
                            <button type="submit" class="absolute ltr:left-2 rtl:right-2 top-2 text-gray-500 hover:text-red-500 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- القسم الأيمن: أدوات المستخدم، أزرار الدخول، واللغة -->
                    <div class="right flex items-center gap-1 min-[375px]:gap-1.5 sm:gap-2 md:gap-3 flex-shrink-0">

                        <!-- 1. حالة المستخدم مسجل الدخول -->
                        @auth
                        <div class="user-actions flex items-center gap-1 min-[375px]:gap-1.5 sm:gap-2">

                            <!-- صندوق الإشعارات الذكي المستقل -->
                            <div class="notifications relative" x-data="{ open: false }" @click.outside="open = false">
                                <div @click="open = !open; if(open) { $wire.markNotificationsAsRead(); }"
                                     class="notifications-icon bg-slate-900/80 border border-slate-800 hover:border-red-600/50 p-1.5 min-[375px]:p-2 rounded-lg transition duration-200 cursor-pointer relative">
                                    <x-fas-bell class="w-3 h-3 min-[375px]:w-3.5 min-[375px]:h-3.5 text-gray-400 hover:text-white transition pointer-events-none" />

                                    @if($unreadNotificationsCount > 0)
                                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center shadow-md pointer-events-none">
                                            {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                                        </span>
                                    @endif
                                </div>

                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="notifications-list-wrapper absolute right-0 rtl:left-0 rtl:right-auto top-[calc(100%+12px)] w-[calc(100vw-1rem)] max-w-xs sm:w-80 bg-[#0f1526] border border-slate-800 rounded-xl shadow-2xl shadow-black/90 select-none overflow-hidden z-50" x-cloak>

                                    <div class="px-4 py-2.5 bg-slate-900/80 border-b border-slate-800 flex justify-between items-center">
                                        <span class="text-xs font-bold text-gray-300 uppercase tracking-wider">{{ __('components/navbar.case_updates') }}</span>
                                        <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                                    </div>

                                    <div class="notifications-scroll-container max-h-[280px] overflow-y-auto divide-y divide-slate-800">
                                        <ul class="notifications-list flex flex-col">
                                            @forelse($notifications as $notification)
                                                @include('partials.notification_item', ['notification' => $notification])
                                            @empty
                                                <li class="px-4 py-6 text-center text-xs text-gray-500">{{ __('components/navbar.no_notifications') }}</li>
                                            @endforelse
                                        </ul>

                                        @if($hasMoreNotifications)
                                            <button wire:click="loadMoreNotifications"
                                                    class="notifications-load-more bg-slate-900 hover:bg-red-900/25 text-gray-400 hover:text-red-400 text-xs uppercase w-full py-2.5 font-bold tracking-wider border-t border-slate-800 transition block">
                                                {{ __('components/navbar.load_more') }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- قائمة حساب المستخدم المنسدلة المستقلة -->
                            <div class="user-menu-dropdown relative" x-data="{ open: false }" @click.outside="open = false">
                                <button @click="open = !open" type="button" class="flex items-center gap-1 min-[375px]:gap-1.5 bg-slate-900/80 border border-slate-800 hover:border-red-600/50 py-1 min-[375px]:py-1.5 px-1.5 min-[375px]:px-2 rounded-lg transition duration-200 cursor-pointer">
                                    <div class="w-4 h-4 min-[375px]:w-5 min-[375px]:h-5 rounded-full bg-red-950/80 border border-red-800/60 flex items-center justify-center text-red-400 font-bold text-[9px] min-[375px]:text-[10px] pointer-events-none">
                                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="text-xs font-medium text-gray-300 hidden sm:inline-block max-w-[80px] truncate pointer-events-none">{{ Auth::user()->name }}</span>
                                    <svg class="w-2.5 h-2.5 min-[375px]:w-3 min-[375px]:h-3 text-gray-400 transition-transform duration-200 pointer-events-none" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute right-0 rtl:left-0 rtl:right-auto top-[calc(100%+8px)] w-48 bg-[#0f1526] border border-slate-800 rounded-xl shadow-2xl shadow-black/90 overflow-hidden z-50" x-cloak>
                                    <div class="px-3 py-2.5 bg-slate-900/90 border-b border-slate-800">
                                        <p class="text-xs font-bold text-gray-200 truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-[10px] text-gray-400 truncate">{{ Auth::user()->email }}</p>
                                    </div>

                                    <div class="py-1">
                                        <a href="/profile" class="flex items-center gap-2 px-3 py-2 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white transition">
                                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            <span>{{ __('components/navbar.profile_settings') }}</span>
                                        </a>

                                        <a href="{{ route('member.stories.index') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white transition">
                                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                            <span>{{ __('components/navbar.my_stories') }}</span>
                                        </a>

                                        @if(Auth::user()->hasAnyRole(['super-admin', 'editor', 'writer']))
                                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-gray-300 hover:bg-slate-800/80 hover:text-white transition">
                                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                                            </svg>
                                            <span>
                                                {{ Auth::user()->hasRole('writer') && !Auth::user()->hasAnyRole(['super-admin', 'editor'])
                                                    ? __('components/navbar.writer_dashboard')
                                                    : __('components/navbar.admin_dashboard') }}
                                            </span>
                                        </a>
                                        @endif
                                    </div>

                                    <div class="border-t border-slate-800 py-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-rose-400 hover:bg-rose-950/30 transition text-left rtl:text-right">
                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                                <span>{{ __('components/navbar.log_out') }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endauth

                        <!-- 2. حالة المستخدم زائر (Guest) -->
                        @guest
                        <div class="auth-buttons hidden sm:flex items-center gap-1.5 sm:gap-2">
                            <a href="{{ route('login') }}" class="text-xs font-semibold text-gray-300 hover:text-white bg-slate-900 border border-slate-800 px-2.5 py-1.5 rounded-md transition">
                                {{ __('components/navbar.log_in') }}
                            </a>
                            <a href="{{ route('register') }}" class="text-xs font-semibold text-white bg-red-600 hover:bg-red-700 px-2.5 py-1.5 rounded-md shadow-sm transition">
                                {{ __('components/navbar.sign_up') }}
                            </a>
                        </div>
                        @endguest

                        @php
                            $currentLocale = app()->getLocale();
                            $supportedLocales = LaravelLocalization::getSupportedLocales();
                            $currentNative = $supportedLocales[$currentLocale]['native'] ?? strtoupper($currentLocale);
                        @endphp
                        <div class="relative flex-shrink-0 hidden min-[375px]:block"
                            x-data="{ langOpen: false }"
                            @click.outside="langOpen = false">
                            <button type="button"
                                    @click="langOpen = !langOpen"
                                    :aria-expanded="langOpen"
                                    class="flex items-center gap-1.5 bg-slate-900 border border-slate-800 hover:border-red-600/50 text-gray-300 hover:text-white text-xs font-medium rounded-md px-2.5 py-1.5 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                                </svg>
                                <span class="uppercase text-[11px] text-slate-400">{{ $currentLocale }}</span>
                                <span class="hidden md:inline">{{ $currentNative }}</span>
                                <svg class="w-3 h-3 text-gray-500 transition-transform duration-200"
                                    :class="langOpen ? 'rotate-180' : ''"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="langOpen"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                class="absolute right-0 rtl:left-0 rtl:right-auto top-full mt-2 w-40 bg-[#0f1526] border border-slate-800 rounded-xl shadow-2xl shadow-black/90 py-1.5 z-50"
                                x-cloak>
                                @foreach($supportedLocales as $localeCode => $properties)
                                    @php
                                        $isActive = $currentLocale === $localeCode;
                                        $url = LaravelLocalization::getLocalizedURL($localeCode, null, [], true);
                                    @endphp
                                    <a href="{{ $url }}"
                                    class="flex items-center justify-between px-3 py-2 text-xs transition {{ $isActive ? 'bg-red-600/15 text-red-400 font-bold' : 'text-gray-300 hover:bg-slate-800/80 hover:text-white' }}">
                                        <span>{{ $properties['native'] }}</span>
                                        <span class="text-[10px] uppercase {{ $isActive ? 'text-red-400' : 'text-slate-500' }}">
                                            {{ $localeCode }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- قائمة الجوال والأجهزة اللوحية المنسدلة -->
            <div x-show="mobileMenuOpen"
                 x-transition
                 class="lg:hidden border-t border-slate-800 bg-[#0a0f1f]/95 backdrop-blur-md px-4 py-3 space-y-3" x-cloak>

                <!-- حقل البحث يظهر هنا للشاشات الصغيرة جداً -->
                <form action="{{ route('search') }}" method="GET" class="relative sm:hidden">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="{{ __('components/navbar.search_placeholder') }}"
                        class="w-full bg-slate-900 border border-slate-800 text-gray-200 placeholder-gray-500 text-xs rounded-lg ltr:pl-9 ltr:pr-3 rtl:pr-9 rtl:pl-3 py-2 focus:outline-none focus:border-red-600/60 transition"
                        required
                    />
                    <button type="submit" class="absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-gray-500 hover:text-red-500 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>

                <!-- أزرار الدخول والتسجيل للموبايل إذا كان زائر -->
                @guest
                <div class="flex sm:hidden gap-2 pb-2 border-b border-slate-800">
                    <a href="{{ route('login') }}" class="flex-1 text-center text-xs font-semibold text-gray-300 bg-slate-900 border border-slate-800 py-2 rounded-lg">
                        {{ __('components/navbar.log_in') }}
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 text-center text-xs font-semibold text-white bg-red-600 py-2 rounded-lg">
                        {{ __('components/navbar.sign_up') }}
                    </a>
                </div>
                @endguest

                <!-- محدد اللغة — يظهر هنا فقط على < 375px لتعويض إخفائه من الشريط العلوي -->
                <div class="min-[375px]:hidden pb-2 border-b border-slate-800">
                    <label class="block text-[10px] text-gray-400 font-medium mb-1">{{ __('components/navbar.language') }}:</label>
                    <select class="lang-switcher w-full bg-slate-900 border border-slate-800 text-gray-300 text-xs rounded-lg px-2 py-2 focus:outline-none focus:border-red-600/60 cursor-pointer capitalize" onchange="location=this.value;">
                        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            <option value="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}" {{ app()->getLocale() == $localeCode ? 'selected' : '' }} class="bg-[#0a0f1f] text-gray-300">
                                {{ $properties['native'] }} ({{ strtoupper($localeCode) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- روابط التنقل الشاملة في قائمة الجوال -->
                <div class="space-y-1">
                    <a href="{{ route('categories.index') }}" class="flex items-center gap-2 text-red-400 hover:text-red-300 bg-red-950/20 hover:bg-red-950/40 px-3 py-2 rounded-lg text-xs font-bold border border-red-900/30 transition">
                        <span>📁</span> {{ __('components/navbar.view_all_categories') }}
                    </a>
                    <a href="{{ route('articles.index') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        📰 {{ __('components/navbar.articles') }}
                    </a>
                    <a href="{{ route('games.index') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        🎮 {{ __('components/navbar.games') }}
                    </a>
                    <a href="{{ route('stories.index') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        📖 {{ __('components/navbar.stories') }}
                    </a>
                    <a href="{{ route('suggestions.index') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        {{ __('components/navbar.suggestions') }}
                    </a>
                    <a href="{{ route('community.cases.index') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        {{ __('components/navbar.community') }}
                    </a>
                    <a href="{{ route('books.index') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        {{ __('components/navbar.books') }}
                    </a>
                    <a href="{{ route('media-summaries.index') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        {{ __('components/navbar.media_summaries') }}
                    </a>
                    <a href="{{ route('map') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        🗺️ {{ __('components/navbar.map') }}
                    </a>
                    <a href="{{ route('about') }}" class="block text-gray-300 hover:text-red-500 hover:bg-slate-900/60 px-3 py-2 rounded-lg text-xs font-medium transition">
                        {{ __('components/navbar.about') }}
                    </a>
                </div>

            </div>
        </nav>

        <!-- نافذة الـ Modal المنبثقة لعرض رسالة إشعار الاقتراح -->
        @if($showSuggestionModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-sm" x-cloak>
                <div class="bg-[#0f1526] border border-slate-800 rounded-2xl w-full max-w-md p-6 shadow-2xl relative" @click.outside="$wire.set('showSuggestionModal', false)">

                    <div class="flex justify-between items-center pb-3 border-b border-slate-800 mb-4">
                        <h3 class="text-sm font-bold text-gray-200 flex items-center gap-2">
                            <span>📢</span> {{ __('components/navbar.suggestion_update_title') }}
                        </h3>
                        <button wire:click="$set('showSuggestionModal', false)" type="button" class="text-gray-500 hover:text-white text-base">&times;</button>
                    </div>

                    <div class="py-3 text-xs text-gray-300 leading-relaxed bg-slate-900/50 p-3 rounded-xl border border-slate-800/80">
                        <p>{{ $modalMessage }}</p>
                    </div>

                    <div class="flex justify-end pt-3 border-t border-slate-800 mt-2">
                        <button wire:click="closeAndMarkAsRead" type="button" class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl transition shadow-lg shadow-red-900/20">
                            {{ __('components/navbar.got_it_close') }}
                        </button>
                    </div>

                </div>
            </div>
        @endif

        <!-- شريط مسرح الجريمة التكتيكي -->
        <div class="crime-scene-tape left-0 z-30 h-[3px] bg-yellow-500"></div>
    </div>
</div>

<style>
    .categories-scroll-container {
        scrollbar-width: thin;
        scrollbar-color: #1e293b #0f1526;
    }
    .categories-scroll-container::-webkit-scrollbar {
        width: 5px;
    }
    .categories-scroll-container::-webkit-scrollbar-track {
        background: #0f1526;
        border-radius: 9999px;
        margin: 4px 0;
    }
    .categories-scroll-container::-webkit-scrollbar-thumb {
        background: #1e293b;
        border-radius: 9999px;
    }
    .categories-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #dc2626;
    }

    .crime-scene-tape {
        background-image: linear-gradient(
            -45deg,
            #eab308 25%, #000 25%,
            #000 50%, #eab308 50%,
            #eab308 75%, #000 75%, #000
        );
        background-size: 20px 20px;
    }
    [x-cloak] { display: none !important; }

    .notifications-scroll-container::-webkit-scrollbar {
        width: 4px;
    }
    .notifications-scroll-container::-webkit-scrollbar-track {
        background: #0f1526;
    }
    .notifications-scroll-container::-webkit-scrollbar-thumb {
        background: #1e293b;
        border-radius: 4px;
    }
    .notifications-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #dc2626;
    }
</style>