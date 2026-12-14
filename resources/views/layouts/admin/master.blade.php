<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'ur']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Adding session values to use them by javascript --}}
    @if(session('success'))
        <meta name="session-success" content="{{ session('success') }}">
    @endif
    @if(session('error'))
        <meta name="session-error" content="{{ session('error') }}">
    @endif

    <title>@yield('title', __('pages/admin/layout.admin')) - {{ config('app.name') }}</title>

    {{-- Tailwind CSS via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .admin-sidebar-scroll {
            height: 100vh;
            overflow-y: auto !important;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.45) rgba(15, 23, 42, 0.35);
        }
        .admin-sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.35);
        }
        .admin-sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(148, 163, 184, 0.45);
            border-radius: 9999px;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background-color: rgba(148, 163, 184, 0.75);
        }
    </style>

    {{-- Additional Styles --}}
    @stack('styles')
</head>
<body class="bg-slate-100 font-sans antialiased overflow-x-hidden">

    <div class="min-h-screen flex">

        {{-- ================= SIDEBAR ================= --}}
        @include('admin.partials.sidebar')

        {{-- ================= CONTENT AREA ================= --}}
        <div class="flex-1 min-w-0 flex flex-col" style="margin-inline-start: 18rem;">

            {{-- Top Header --}}
            @include('admin.partials.header')

            {{-- Main Content (Your pages go here) --}}
            <main class="p-8 flex-1">
                <div class="bg-white/90 rounded-2xl shadow-sm p-6 border border-slate-200 min-h-[600px]">

                    {{-- Page Title --}}
                    @hasSection('page-title')
                        <h1 class="text-2xl font-bold text-slate-800 mb-6">
                            @yield('page-title')
                        </h1>
                    @endif

                    {{-- Content Area --}}
                    @yield('content')

                    @isset($slot)
                        {{ $slot }}
                    @endisset

                </div>
            </main>

            {{-- Footer --}}
            @include('admin.partials.footer')
        </div>
    </div>

    {{-- Scripts --}}
    @stack('scripts')
    @livewireScripts
</body>
</html>