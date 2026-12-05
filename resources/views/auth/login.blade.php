<x-guest-layout>
    <div class="mb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
            <h1 class="text-lg font-bold text-white tracking-wide">
                {{ __('Log in') }}
            </h1>
        </div>
        <p class="text-xs text-slate-400">
            {{ __('Sign in to access your account, bookmarks, and discussions.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-xs text-emerald-400 bg-emerald-950/50 border border-emerald-800/60 rounded-lg px-3 py-2" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-xs font-semibold text-slate-300 mb-1" />
            <x-text-input id="email"
                          class="block mt-1 w-full bg-slate-900/90 border border-slate-700/80 text-white placeholder-slate-500 rounded-xl px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-red-500/30"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required
                          autofocus
                          autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-xs font-semibold text-slate-300 mb-1" />

            <x-text-input id="password"
                          class="block mt-1 w-full bg-slate-900/90 border border-slate-700/80 text-white placeholder-slate-500 rounded-xl px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-red-500/30"
                          type="password"
                          name="password"
                          required
                          autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between gap-2 pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       class="rounded bg-slate-900 border-slate-700 text-red-600 shadow-2xs focus:ring-red-500/40"
                       name="remember">
                <span class="ms-2 text-xs text-slate-400">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs text-slate-400 hover:text-red-400 transition rounded-md focus:outline-none"
                   href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center bg-red-600 hover:bg-red-700 active:bg-red-800 text-white font-semibold text-xs sm:text-sm py-2.5 px-4 rounded-xl border border-red-500/30 shadow-md transition">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-xs text-slate-400 pt-1">
                {{ __("Don't have an account?") }}
                <a href="{{ route('register') }}" class="text-red-400 hover:text-red-300 font-semibold transition">
                    {{ __('Register') }}
                </a>
            </p>
        @endif

        <div class="relative my-5">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-800"></div>
            </div>
            <div class="relative flex justify-center text-[11px]">
                <span class="bg-[#0f1526] px-2.5 text-slate-500">{{ __('Or continue with') }}</span>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <!-- Google Login Button -->
            <a href="{{ route('social.redirect', 'google') }}"
               class="w-full flex items-center justify-center gap-3 bg-slate-900 hover:bg-slate-800 border border-slate-700/80 hover:border-slate-600 text-slate-200 font-semibold text-xs py-2.5 px-4 rounded-xl transition">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                    <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.6 2.8C6.1 7.2 8.8 5 12 5z"/>
                    <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.7-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.7z"/>
                    <path fill="#FBBC05" d="M5.2 14.8c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3L1.6 7.4C.6 9.4 0 11.6 0 14s.6 4.6 1.6 6.6l3.6-2.8z"/>
                    <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.2 0-5.9-2.2-6.8-5.1l-3.6 2.8C3.5 20.4 7.4 24 12 24z"/>
                </svg>
                <span>Continue with Google</span>
            </a>

            {{--
            <!-- Facebook Login Button -->
            <a href="{{ route('social.redirect', 'facebook') }}" class="w-full flex items-center justify-center gap-3 bg-[#1877F2] hover:bg-[#166fe5] text-white font-semibold text-xs py-2.5 px-4 rounded-xl transition shadow-2xs">
                <svg class="w-4 h-4 fill-current"><!-- SVG icon for Facebook --></svg>
                <span>Continue with Facebook</span>
            </a>
            --}}
        </div>
    </form>
</x-guest-layout>