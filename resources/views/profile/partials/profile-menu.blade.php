<div class="flex items-center border border-slate-800 mb-6 bg-slate-900/90 backdrop-blur-md p-1.5 rounded-xl shadow-xl gap-1 overflow-x-auto">

    <!-- 1. العناصر المحفوظة -->
    <a href="{{ route('profile.saved') }}"
       class="text-center px-4 py-2 text-xs font-semibold rounded-lg transition-all duration-150 whitespace-nowrap
       {{ request()->routeIs('profile.saved')
           ? 'bg-red-950/60 text-red-400 border border-red-900/50 shadow-sm'
           : 'text-slate-400 hover:text-white hover:bg-slate-800/60'
       }}">
        {{ __('pages/profile/menu.saved_items') }}
    </a>

    <!-- 2. المتابعات -->
    <a href="{{ route('profile.following') }}"
       class="text-center px-4 py-2 text-xs font-semibold rounded-lg transition-all duration-150 whitespace-nowrap
       {{ request()->routeIs('profile.following')
           ? 'bg-red-950/60 text-red-400 border border-red-900/50 shadow-sm'
           : 'text-slate-400 hover:text-white hover:bg-slate-800/60'
       }}">
        {{ __('pages/profile/menu.following') }}
    </a>

    <!-- 3. قضاياي -->
    <a href="{{ route('profile.cases') }}"
       class="text-center px-4 py-2 text-xs font-semibold rounded-lg transition-all duration-150 whitespace-nowrap
       {{ request()->routeIs('profile.cases')
           ? 'bg-red-950/60 text-red-400 border border-red-900/50 shadow-sm'
           : 'text-slate-400 hover:text-white hover:bg-slate-800/60'
       }}">
        {{ __('pages/profile/menu.my_cases') }}
    </a>

    <!-- 4. إعدادات الحساب -->
    <a href="{{ route('profile.edit') }}"
       class="text-center px-4 py-2 text-xs font-semibold rounded-lg transition-all duration-150 whitespace-nowrap
       {{ request()->routeIs('profile.edit')
           ? 'bg-red-950/60 text-red-400 border border-red-900/50 shadow-sm'
           : 'text-slate-400 hover:text-white hover:bg-slate-800/60'
       }}">
        {{ __('pages/profile/menu.account_settings') }}
    </a>

</div>