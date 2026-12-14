@extends('layouts.main')

@section('title', __('pages/static/contact.title'))

@section('content')
<div class="container mx-auto px-4 py-12 md:py-16 max-w-5xl">
    {{-- Header --}}
    <section class="rounded-3xl bg-slate-900 border border-slate-800 px-6 py-10 md:px-12 md:py-14 mb-12 text-center shadow-xl">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 mb-5">
            {{ __('pages/static/contact.badge') }}
        </span>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-4">
            {{ __('pages/static/contact.title') }}
        </h1>
        <p class="text-base md:text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
            {{ __('pages/static/contact.subtitle') }}
        </p>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-10">
        {{-- Info Column --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-2xl bg-slate-900/90 border border-slate-800 p-6 md:p-7">
                <div class="w-11 h-11 rounded-xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-white mb-2">{{ __('pages/static/contact.cards.email.title') }}</h2>
                <p class="text-sm text-indigo-300 font-medium mb-2" dir="ltr">{{ __('pages/static/contact.cards.email.value') }}</p>
                <p class="text-xs text-slate-400 leading-relaxed">{{ __('pages/static/contact.cards.email.response') }}</p>
            </div>

            <div class="rounded-2xl bg-slate-900/90 border border-slate-800 p-6 md:p-7">
                <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-white mb-2">{{ __('pages/static/contact.cards.editorial.title') }}</h2>
                <p class="text-sm text-slate-400 leading-relaxed">{{ __('pages/static/contact.cards.editorial.description') }}</p>
            </div>

            <div class="rounded-2xl bg-slate-950/70 border border-slate-800/80 p-5 text-xs text-slate-400 leading-relaxed space-y-2">
                <p>{{ __('pages/static/contact.disclaimer') }}</p>
                <p>{{ __('pages/static/contact.privacy_note') }}</p>
            </div>
        </div>

        {{-- Form Column --}}
        <div class="lg:col-span-7 rounded-2xl bg-slate-900/90 border border-slate-800 p-6 md:p-8">
            <h2 class="text-2xl font-bold text-white mb-6">{{ __('pages/static/contact.form.title') }}</h2>

            @if(session('success'))
                <div class="mb-6 rounded-xl bg-emerald-500/15 border border-emerald-500/30 px-4 py-3.5 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl bg-rose-500/15 border border-rose-500/30 px-4 py-3.5 text-sm text-rose-300">
                    {{ __('pages/static/contact.error_message') }}
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Honeypot field (hidden from real users) --}}
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="contact-name" class="block text-sm font-medium text-slate-300 mb-2">
                            {{ __('pages/static/contact.form.name') }}
                        </label>
                        <input id="contact-name" type="text" name="name"
                               value="{{ old('name', auth()->user()->name ?? '') }}"
                               class="w-full rounded-xl bg-slate-950 border @error('name') border-rose-500 @else border-slate-800 @enderror px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none"
                               placeholder="{{ __('pages/static/contact.form.name_placeholder') }}">
                        @error('name')
                            <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-email" class="block text-sm font-medium text-slate-300 mb-2">
                            {{ __('pages/static/contact.form.email') }}
                        </label>
                        <input id="contact-email" type="email" name="email"
                               value="{{ old('email', auth()->user()->email ?? '') }}"
                               class="w-full rounded-xl bg-slate-950 border @error('email') border-rose-500 @else border-slate-800 @enderror px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none"
                               placeholder="{{ __('pages/static/contact.form.email_placeholder') }}">
                        @error('email')
                            <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="contact-subject" class="block text-sm font-medium text-slate-300 mb-2">
                        {{ __('pages/static/contact.form.subject') }}
                    </label>
                    <select id="contact-subject" name="subject"
                            class="w-full rounded-xl bg-slate-950 border @error('subject') border-rose-500 @else border-slate-800 @enderror px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        <option value="">{{ __('pages/static/contact.form.subjects.select') }}</option>
                        <option value="general" {{ old('subject') === 'general' ? 'selected' : '' }}>{{ __('pages/static/contact.form.subjects.general') }}</option>
                        <option value="correction" {{ old('subject') === 'correction' ? 'selected' : '' }}>{{ __('pages/static/contact.form.subjects.correction') }}</option>
                        <option value="suggestion" {{ old('subject') === 'suggestion' ? 'selected' : '' }}>{{ __('pages/static/contact.form.subjects.suggestion') }}</option>
                        <option value="collaboration" {{ old('subject') === 'collaboration' ? 'selected' : '' }}>{{ __('pages/static/contact.form.subjects.collaboration') }}</option>
                        <option value="other" {{ old('subject') === 'other' ? 'selected' : '' }}>{{ __('pages/static/contact.form.subjects.other') }}</option>
                    </select>
                    @error('subject')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact-message" class="block text-sm font-medium text-slate-300 mb-2">
                        {{ __('pages/static/contact.form.message') }}
                    </label>
                    <textarea id="contact-message" name="message" rows="6"
                              class="w-full rounded-xl bg-slate-950 border @error('message') border-rose-500 @else border-slate-800 @enderror px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none"
                              placeholder="{{ __('pages/static/contact.form.message_placeholder') }}">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                @auth
                <div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="anonymous" value="1" {{ old('anonymous') ? 'checked' : '' }}
                               class="rounded bg-slate-950 border-slate-700 text-indigo-500 focus:ring-indigo-500">
                        <span class="text-sm text-slate-400">{{ __('pages/static/contact.form.anonymous') }}</span>
                    </label>
                </div>
                @endauth

                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition-colors cursor-pointer">
                    {{ __('pages/static/contact.form.submit') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection