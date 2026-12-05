<x-guest-layout>
    <div class="mb-5">
        <div class="flex items-center gap-2 mb-1">
            <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
            <h1 class="text-lg font-bold text-white tracking-wide">
                {{ __('Verify Email') }}
            </h1>
        </div>
        <p class="text-xs text-slate-400 leading-relaxed">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-xs font-medium text-emerald-400 bg-emerald-950/50 border border-emerald-800/60 rounded-lg px-3 py-2">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-5 flex items-center justify-between gap-3 pt-2 border-t border-slate-800/80">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button class="bg-red-600 hover:bg-red-700 active:bg-red-800 text-white font-semibold text-xs py-2.5 px-4 rounded-xl border border-red-500/30 shadow-md transition">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="text-xs text-slate-400 hover:text-red-400 transition rounded-md focus:outline-none cursor-pointer">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>