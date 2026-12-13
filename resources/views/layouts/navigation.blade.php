@php
    $isStaff = Auth::check() && Auth::user()->hasAnyRole(['super-admin', 'editor']);
    $homeUrl = \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/');
    $primaryRouteUrl = ($isStaff && \Illuminate\Support\Facades\Route::has('dashboard')) ? route('dashboard') : $homeUrl;
    $primaryRouteLabel = ($isStaff && \Illuminate\Support\Facades\Route::has('dashboard'))
        ? __('pages/profile/navigation.dashboard')
        : __('pages/profile/navigation.home');
    $isPrimaryActive = ($isStaff && \Illuminate\Support\Facades\Route::has('dashboard'))
        ? request()->routeIs('dashboard')
        : ((\Illuminate\Support\Facades\Route::has('home') && request()->routeIs('home')) || request()->is('/'));
@endphp

<nav x-data="{ open: false }" class="bg-[#0f1526] border-b border-slate-800 shadow-md sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex min-w-0">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ $primaryRouteUrl }}" class="inline-flex items-center justify-center p-1.5 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-red-600/50 transition">
                        <x-application-logo class="block h-7 w-auto fill-current text-red-500" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-5 rtl:space-x-reverse sm:-my-px sm:ms-8 sm:flex overflow-x-auto">
                    <x-nav-link :href="$primaryRouteUrl"
                                :active="$isPrimaryActive"
                                class="text-xs font-semibold whitespace-nowrap {{ $isPrimaryActive ? 'text-white border-red-600' : 'text-slate-400 hover:text-white hover:border-slate-700' }}">
                        {{ $primaryRouteLabel }}
                    </x-nav-link>

                    <x-nav-link :href="route('profile.saved')"
                                :active="request()->routeIs('profile.saved')"
                                class="text-xs font-semibold whitespace-nowrap {{ request()->routeIs('profile.saved') ? 'text-white border-red-600' : 'text-slate-400 hover:text-white hover:border-slate-700' }}">
                        {{ __('pages/profile/navigation.saved_items') }}
                    </x-nav-link>

                    <x-nav-link :href="route('profile.following')"
                                :active="request()->routeIs('profile.following')"
                                class="text-xs font-semibold whitespace-nowrap {{ request()->routeIs('profile.following') ? 'text-white border-red-600' : 'text-slate-400 hover:text-white hover:border-slate-700' }}">
                        {{ __('pages/profile/navigation.following') }}
                    </x-nav-link>

                    <x-nav-link :href="route('profile.cases')"
                                :active="request()->routeIs('profile.cases')"
                                class="text-xs font-semibold whitespace-nowrap {{ request()->routeIs('profile.cases') ? 'text-white border-red-600' : 'text-slate-400 hover:text-white hover:border-slate-700' }}">
                        {{ __('pages/profile/navigation.my_cases') }}
                    </x-nav-link>

                    <x-nav-link :href="route('profile.edit')"
                                :active="request()->routeIs('profile.edit')"
                                class="text-xs font-semibold whitespace-nowrap {{ request()->routeIs('profile.edit') ? 'text-white border-red-600' : 'text-slate-400 hover:text-white hover:border-slate-700' }}">
                        {{ __('pages/profile/navigation.account_settings') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 shrink-0">
                <x-dropdown align="right" width="48" contentClasses="py-1 bg-[#0f1526] border border-slate-800 rounded-xl shadow-xl">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3.5 py-2 border border-slate-800 text-xs leading-4 font-semibold rounded-xl text-slate-200 bg-slate-900/90 hover:bg-slate-800 hover:text-white focus:outline-none transition ease-in-out duration-150 cursor-pointer">
                            <div>{{ Auth::user()->name }}</div>

                            <div>
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')"
                                         class="text-xs font-medium text-slate-300 hover:bg-slate-800/80 hover:text-white">
                            {{ __('pages/profile/navigation.profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                             class="text-xs font-medium text-rose-400 hover:bg-rose-950/50 hover:text-rose-300"
                                             onclick="event.preventDefault();
                                                         this.closest('form').submit();">
                                {{ __('pages/profile/navigation.log_out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0b101e] border-t border-slate-800/90">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="$primaryRouteUrl"
                                   :active="$isPrimaryActive"
                                   class="rounded-lg text-xs font-semibold {{ $isPrimaryActive ? 'bg-red-950/60 text-red-400 border-red-600' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                {{ $primaryRouteLabel }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile.saved')"
                                   :active="request()->routeIs('profile.saved')"
                                   class="rounded-lg text-xs font-semibold {{ request()->routeIs('profile.saved') ? 'bg-red-950/60 text-red-400 border-red-600' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                {{ __('pages/profile/navigation.saved_items') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile.following')"
                                   :active="request()->routeIs('profile.following')"
                                   class="rounded-lg text-xs font-semibold {{ request()->routeIs('profile.following') ? 'bg-red-950/60 text-red-400 border-red-600' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                {{ __('pages/profile/navigation.following') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile.cases')"
                                   :active="request()->routeIs('profile.cases')"
                                   class="rounded-lg text-xs font-semibold {{ request()->routeIs('profile.cases') ? 'bg-red-950/60 text-red-400 border-red-600' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                {{ __('pages/profile/navigation.my_cases') }}
            </x-nav-link>

            <x-responsive-nav-link :href="route('profile.edit')"
                                   :active="request()->routeIs('profile.edit')"
                                   class="rounded-lg text-xs font-semibold {{ request()->routeIs('profile.edit') ? 'bg-red-950/60 text-red-400 border-red-600' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                {{ __('pages/profile/navigation.account_settings') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-slate-800">
            <div class="px-4">
                <div class="font-semibold text-sm text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-slate-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                                           class="rounded-lg text-xs text-rose-400 hover:text-rose-300 hover:bg-rose-950/40"
                                           onclick="event.preventDefault();
                                                       this.closest('form').submit();">
                        {{ __('pages/profile/navigation.log_out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>