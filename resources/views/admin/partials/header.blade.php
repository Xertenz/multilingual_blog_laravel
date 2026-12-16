@php
    $configLocales = config('laravellocalization.supportedLocales');
    $supportedLocales = (is_array($configLocales) && !empty($configLocales))
        ? $configLocales
        : [
            'ar' => ['native' => 'العربية'],
            'en' => ['native' => 'English'],
        ];
    $currentLocale = app()->getLocale();

    $buildLocaleUrl = function (string $localeCode) use ($supportedLocales): string {
        $currentPath = trim(request()->path(), '/');
        $segments = $currentPath === '' ? [] : explode('/', $currentPath);

        if (!empty($segments) && array_key_exists($segments[0], $supportedLocales)) {
            $segments[0] = $localeCode;
        } else {
            array_unshift($segments, $localeCode);
        }

        $queryString = request()->getQueryString();
        return url(implode('/', $segments)) . ($queryString ? '?' . $queryString : '');
    };
@endphp

<header class="bg-white border-b border-slate-200 px-8 py-4">
    <div class="flex justify-between items-center gap-4">
        {{-- Breadcrumb (يظهر المسار الحالي) --}}
        <div class="text-sm breadcrumbs">
            <span class="text-slate-400">{{ __('pages/admin/layout.admin') }}</span>
            <span class="mx-2 text-slate-400">/</span>
            <span class="text-slate-600 font-medium">@yield('page-title', __('pages/admin/layout.dashboard'))</span>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            {{-- Search --}}
            <div class="relative">
                <input type="text"
                       placeholder="{{ __('pages/admin/layout.search_placeholder') }}"
                       class="w-64 ps-10 pe-4 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                <svg class="w-4 h-4 text-slate-400 absolute start-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>

            {{-- Language Switcher --}}
            @if(!empty($supportedLocales))
                <div class="relative flex items-center">
                    <label for="admin-header-locale" class="sr-only">{{ __('pages/admin/sidebar.language_section') }}</label>
                    <svg class="w-4 h-4 text-indigo-600 pointer-events-none absolute start-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                    </svg>

                    <select id="admin-header-locale"
                            onchange="if (this.value) window.location.assign(this.value);"
                            class="appearance-none bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold ps-9 pe-8 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition cursor-pointer">
                        @foreach($supportedLocales as $localeCode => $properties)
                            @php
                                $nativeName = is_array($properties) ? ($properties['native'] ?? strtoupper($localeCode)) : strtoupper($localeCode);
                                $switchUrl = $buildLocaleUrl($localeCode);
                            @endphp
                            <option value="{{ $switchUrl }}" {{ $localeCode === $currentLocale ? 'selected' : '' }}>
                                {{ $nativeName }} ({{ strtoupper($localeCode) }})
                            </option>
                        @endforeach
                    </select>

                    <svg class="w-4 h-4 text-slate-400 pointer-events-none absolute end-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            @endif

            {{-- Notifications --}}
            <button type="button" class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
                <span class="absolute top-1 end-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>
        </div>
    </div>
</header>