<x-guest-layout>
    <div class="mb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
            <h1 class="text-lg font-bold text-white tracking-wide">
                {{ __('Forgot Password') }}
            </h1>
        </div>
        <p class="text-xs text-slate-400 leading-relaxed">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-xs text-emerald-400 bg-emerald-950/50 border border-emerald-800/60 rounded-lg px-3 py-2" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
                          autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <div class="pt-2 flex flex-col gap-3">
            <x-primary-button class="w-full justify-center bg-red-600 hover:bg-red-700 active:bg-red-800 text-white font-semibold text-xs sm:text-sm py-2.5 px-4 rounded-xl border border-red-500/30 shadow-md transition">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>

            <a href="{{ route('login') }}" class="text-center text-xs text-slate-400 hover:text-red-400 transition">
                &larr; {{ __('Back to Log in') }}
            </a>
        </div>
    </form>
</x-guest-layout>