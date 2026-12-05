<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — {{ __('File Not Found') }} | Shadow Files</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0f1f] text-slate-200 min-h-screen flex flex-col justify-between antialiased selection:bg-red-600/30 selection:text-red-200">

    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-xl bg-[#0f1526] border border-slate-800 rounded-2xl p-8 sm:p-10 shadow-2xl shadow-black/80 text-center relative overflow-hidden">

            <div class="flex justify-center mb-5">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center group">
                    <img src="{{ asset('images/default-logo.png') }}"
                        alt="{{ __('Shadow Files') }}"
                        class="h-24 sm:h-28 w-auto rounded-2xl object-contain border border-slate-800 group-hover:border-red-600/60 transition shadow-xl shadow-black/60">
                </a>
            </div>

            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-950/60 border border-red-800/50 text-red-400 text-xs font-semibold tracking-wider uppercase mb-5">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                <span>{{ __('Archive Record Missing') }}</span>
            </div>

            <div class="text-6xl sm:text-7xl font-black tracking-widest text-white mb-3">
                4<span class="text-red-600">0</span>4
            </div>

            <h1 class="text-xl sm:text-2xl font-bold text-white mb-2">
                {{ __('This file could not be located') }}
            </h1>

            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-md mx-auto mb-8">
                {{ __('The case, page, or resource you requested may have been moved, sealed, or never existed in the archive.') }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ url('/') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold transition shadow-lg shadow-red-950/40">
                    <span>{{ __('Return to Base') }}</span>
                </a>

                <button type="button"
                        onclick="window.history.back()"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-700/80 text-xs sm:text-sm font-semibold transition cursor-pointer">
                    <span>{{ __('Go Back') }}</span>
                </button>
            </div>
        </div>
    </main>

    <div class="h-[3px] w-full bg-yellow-500 opacity-80"></div>
</body>
</html>