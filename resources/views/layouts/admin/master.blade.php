<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'ur']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- تطبيق حالة الطي مبكراً لتجنب ومضة الانتقال عند تحميل الصفحة --}}
    <script>
        (function () {
            try {
                if (localStorage.getItem('admin_sidebar_collapsed') === '1') {
                    document.documentElement.classList.add('admin-sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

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
            width: 18rem; /* 288px - يعادل w-72 */
            height: 100vh;
            overflow-y: auto !important;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.45) rgba(15, 23, 42, 0.35);
            transition: width 0.2s ease;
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

        .admin-content-area {
            margin-inline-start: 18rem;
            transition: margin-inline-start 0.2s ease;
        }

        /* حالة الشريط المصغر (مشابهة لووردبريس) */
        html.admin-sidebar-collapsed .admin-sidebar-scroll {
            width: 5rem; /* 80px */
        }
        html.admin-sidebar-collapsed .admin-content-area {
            margin-inline-start: 5rem;
        }
        html.admin-sidebar-collapsed .sidebar-label,
        html.admin-sidebar-collapsed .sidebar-badge,
        html.admin-sidebar-collapsed .sidebar-section-title,
        html.admin-sidebar-collapsed .sidebar-collapse-extra {
            display: none !important;
        }
        html.admin-sidebar-collapsed .sidebar-nav-item {
            justify-content: center;
            padding-inline: 0.5rem;
        }
        html.admin-sidebar-collapsed .sidebar-nav-icon-box {
            margin-inline-end: 0 !important;
        }
        html.admin-sidebar-collapsed .sidebar-toggle-icon {
            transform: rotate(180deg);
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
        <div class="admin-content-area flex-1 min-w-0 flex flex-col">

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

    <script>
        const SIDEBAR_LABELS = {
            collapse: @json(__('pages/admin/sidebar.collapse_sidebar')),
            expand: @json(__('pages/admin/sidebar.expand_sidebar')),
        };

        function syncSidebarToggleLabels(isCollapsed) {
            const labelText = isCollapsed ? SIDEBAR_LABELS.expand : SIDEBAR_LABELS.collapse;
            const labelEl = document.getElementById('admin-sidebar-toggle-label');
            const topBtn = document.getElementById('admin-sidebar-toggle-top');
            const bottomBtn = document.getElementById('admin-sidebar-toggle-bottom');

            if (labelEl) {
                labelEl.textContent = labelText;
            }
            if (topBtn) {
                topBtn.title = labelText;
                topBtn.setAttribute('aria-label', labelText);
            }
            if (bottomBtn) {
                bottomBtn.title = labelText;
            }
        }

        function toggleAdminSidebar() {
            const root = document.documentElement;
            const isCollapsed = root.classList.toggle('admin-sidebar-collapsed');
            try {
                localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? '1' : '0');
            } catch (e) {}
            syncSidebarToggleLabels(isCollapsed);
            window.dispatchEvent(new CustomEvent('admin-sidebar-toggled', { detail: { collapsed: isCollapsed } }));
        }

        document.addEventListener('DOMContentLoaded', function () {
            const isCollapsed = document.documentElement.classList.contains('admin-sidebar-collapsed');
            syncSidebarToggleLabels(isCollapsed);
        });
    </script>

    {{-- Scripts --}}
    @stack('scripts')
    @livewireScripts
</body>
</html>