@extends('layouts.main')

@section('title', __('pages/static/about.title'))

@section('meta_tags')
    @vite(['resources/css/about.css'])
@endsection

@section('content')
<div class="container mx-auto px-4 py-12 md:py-16 max-w-6xl">
    {{-- Hero Section --}}
    <section class="relative overflow-hidden rounded-3xl bg-slate-900 border border-slate-800 px-6 py-12 md:px-12 md:py-16 mb-10 md:mb-20 shadow-xl">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 mb-6">
                {{ __('pages/static/about.badge') }}
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white leading-tight mb-6">
                {{ __('pages/static/about.hero.title') }}
            </h1>

            <p class="text-base md:text-lg text-slate-300 leading-relaxed">
                {{ __('pages/static/about.hero.description') }}
            </p>
        </div>
    </section>

    {{-- Platform Sections Overview --}}
    <section class="mb-10 md:mb-20">
        <div class="mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">
                {{ __('pages/static/about.sections_overview.title') }}
            </h2>
            <p class="text-slate-400 text-sm md:text-base leading-relaxed">
                {{ __('pages/static/about.sections_overview.description') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach(__('pages/static/about.sections_overview.items') as $item)
                <div class="rounded-2xl bg-slate-900/90 border border-slate-800 p-6 md:p-7 hover:border-slate-700 transition-colors">
                    <h3 class="text-lg font-bold text-white mb-3">{{ $item['title'] }}</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">{{ $item['description'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Editorial Policy & Verification Process --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-10 mb-10 md:mb-20">
        <div class="lg:col-span-7 rounded-2xl bg-slate-900/90 border border-slate-800 p-6 md:p-8">
            <h2 class="text-2xl font-bold text-white mb-4">
                {{ __('pages/static/about.editorial.title') }}
            </h2>
            <p class="text-slate-300 text-sm md:text-base leading-relaxed mb-7">
                {{ __('pages/static/about.editorial.description') }}
            </p>

            <div class="space-y-5">
                @foreach(__('pages/static/about.editorial.steps') as $step)
                    <div class="rounded-xl bg-slate-950/60 border border-slate-800/80 p-5">
                        <h3 class="text-base font-semibold text-indigo-300 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 rounded-2xl bg-slate-900/90 border border-slate-800 p-6 md:p-8 flex flex-col justify-between gap-8">
            <div>
                <h2 class="text-2xl font-bold text-white mb-4">
                    {{ __('pages/static/about.standards.title') }}
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed mb-7">
                    {{ __('pages/static/about.standards.description') }}
                </p>

                <ul class="space-y-4">
                    @foreach(__('pages/static/about.standards.points') as $point)
                        <li class="flex items-start gap-3 text-sm text-slate-300 leading-relaxed">
                            <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="pt-6 border-t border-slate-800 text-xs text-slate-400 leading-relaxed">
                {{ __('pages/static/about.disclaimer_note') }}
            </div>
        </div>
    </section>

    {{-- Contact & Community CTA --}}
    <section class="rounded-2xl bg-slate-900 border border-slate-800 p-8 md:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6"
             style="padding: 2rem;">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-white mb-3">
                {{ __('pages/static/about.contact_cta.title') }}
            </h2>
            <p class="text-sm md:text-base text-slate-400 leading-relaxed">
                {{ __('pages/static/about.contact_cta.description') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('contact') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition-colors">
                {{ __('pages/static/about.contact_cta.primary_btn') }}
            </a>
        </div>
    </section>
</div>
@endsection