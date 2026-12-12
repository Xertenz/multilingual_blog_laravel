    @extends('layouts.main')
@section('title', __('pages/static/terms.title'))

@section('meta_tags')
    @vite(['resources/css/terms.css'])
@endsection

@section('content')
<div class="container mx-auto px-4 py-16 max-w-4xl">
    <div class="relative">
        <div class="evidence-stamp">{{ __('pages/static/terms.confidential_stamp') }}</div>

        <div class="legal-content">
            <h1>⚖️ {{ __('pages/static/terms.title') }}</h1>

            <p class="text-lg text-gray-400 mb-8">{{ __('pages/static/terms.effective_date', ['date' => now()->translatedFormat('F j, Y')]) }}</p>

            <div class="legal-card">
                <h2>{{ __('pages/static/terms.sections.acceptance.title') }}</h2>
                <p>{{ __('pages/static/terms.sections.acceptance.content') }}</p>
            </div>

            <div class="legal-card">
                <h2>{{ __('pages/static/terms.sections.guidelines.title') }}</h2>
                <p>{{ __('pages/static/terms.sections.guidelines.content') }}</p>
                <ul>
                    @foreach (__('pages/static/terms.sections.guidelines.items') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="legal-card">
                <h2>{{ __('pages/static/terms.sections.intellectual_property.title') }}</h2>
                <p>{{ __('pages/static/terms.sections.intellectual_property.content') }}</p>
            </div>

            <div class="legal-card">
                <h2>{{ __('pages/static/terms.sections.user_contributions.title') }}</h2>
                <p>{{ __('pages/static/terms.sections.user_contributions.content') }}</p>
                <ul>
                    @foreach (__('pages/static/terms.sections.user_contributions.items') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="legal-card">
                <h2>{{ __('pages/static/terms.sections.disclaimer.title') }}</h2>
                <p>{{ __('pages/static/terms.sections.disclaimer.content') }}</p>
            </div>

            <div class="legal-card">
                <h2>{{ __('pages/static/terms.sections.liability.title') }}</h2>
                <p>{{ __('pages/static/terms.sections.liability.content') }}</p>
            </div>

            <div class="legal-card">
                <h2>{{ __('pages/static/terms.sections.changes.title') }}</h2>
                <p>{{ __('pages/static/terms.sections.changes.content') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection