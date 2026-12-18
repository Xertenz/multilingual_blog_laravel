<x-guest-layout>
    <div class="mb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
            <h1 class="text-lg font-bold text-white tracking-wide">
                {{ __('pages/auth/reset-password.heading') }}
            </h1>
        </div>
        <p class="text-xs text-slate-400 leading-relaxed">
            {{ __('pages/auth/reset-password.subtitle') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('pages/auth/reset-password.email')" class="text-xs font-semibold text-slate-300 mb-1" />
            <x-text-input id="email"
                          class="block mt-1 w-full bg-slate-900/90 border border-slate-700/80 text-white placeholder-slate-500 rounded-lg px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-red-500/30"
                          type="email"
                          name="email"
                          :value="old('email', $request->email)"
                          required
                          autofocus
                          autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('pages/auth/reset-password.password')" class="text-xs font-semibold text-slate-300 mb-1" />
            <x-text-input id="password"
                          class="block mt-1 w-full bg-slate-900/90 border border-slate-700/80 text-white placeholder-slate-500 rounded-lg px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-red-500/30"
                          type="password"
                          name="password"
                          required
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('pages/auth/reset-password.confirm_password')" class="text-xs font-semibold text-slate-300 mb-1" />
            <x-text-input id="password_confirmation"
                          class="block mt-1 w-full bg-slate-900/90 border border-slate-700/80 text-white placeholder-slate-500 rounded-lg px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-red-500/30"
                          type="password"
                          name="password_confirmation"
                          required
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-red-400" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center bg-red-600 hover:bg-red-700 active:bg-red-800 text-white font-semibold text-xs sm:text-sm py-2.5 px-4 rounded-lg border border-red-500/30 shadow-md transition">
                {{ __('pages/auth/reset-password.submit') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>