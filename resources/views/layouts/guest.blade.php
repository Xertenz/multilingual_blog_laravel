<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'ur']) ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-200 antialiased bg-[#070b14] selection:bg-red-600/30 selection:text-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 bg-gradient-to-b from-[#070b14] via-[#0a1020] to-[#070b14]">
            <div class="mb-5">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center p-3 rounded-2xl bg-[#0f1526] border border-slate-800 hover:border-red-600/50 transition shadow-md">
                    <x-application-logo class="w-12 h-12 fill-current text-red-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-[#0f1526] border border-slate-800 shadow-xl overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>