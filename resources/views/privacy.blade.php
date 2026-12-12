@extends('layouts.main')
@section('title', __('pages/static/privacy.title'))

@section('meta_tags')
    @vite(['resources/css/privacy.css'])
@endsection

@section('content')
<div class="container mx-auto px-4 py-16 max-w-4xl">

    <div class="relative">
        <div class="evidence-stamp">{{ __('pages/static/privacy.confidential_stamp') }}</div>

        <div class="legal-content">
            <h1>🔒 {{ __('pages/static/privacy.title') }}</h1>

            <p class="text-lg text-gray-400 mb-8">{{ __('pages/static/privacy.last_updated', ['date' => now()->translatedFormat('F j, Y')]) }}</p>

            <div class="legal-card">
                <h2>1. {{ __('pages/static/privacy.sections.information_collect.title') }}</h2>
                <p>{{ __('pages/static/privacy.sections.information_collect.content') }}</p>
                <ul>
                    @foreach (__('pages/static/privacy.sections.information_collect.items') as $item)
                        <li><strong>{{ $item['label'] }}</strong> {{ $item['text'] }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="legal-card">
                <h2>2. {{ __('pages/static/privacy.sections.how_we_use.title') }}</h2>
                <p>{{ __('pages/static/privacy.sections.how_we_use.content') }}</p>
                <ul>
                    @foreach (__('pages/static/privacy.sections.how_we_use.items') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="legal-card">
                <h2>3. {{ __('pages/static/privacy.sections.data_protection.title') }}</h2>
                <p>{{ __('pages/static/privacy.sections.data_protection.content') }}</p>
                <ul>
                    @foreach (__('pages/static/privacy.sections.data_protection.items') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="legal-card">
                <h2>4. {{ __('pages/static/privacy.sections.cookies.title') }}</h2>
                <p>{{ __('pages/static/privacy.sections.cookies.content') }}</p>
                <p>{{ __('pages/static/privacy.sections.cookies.description') }}</p>
            </div>

            <div class="legal-card">
                <h2>5. {{ __('pages/static/privacy.sections.third_party.title') }}</h2>
                <p>{{ __('pages/static/privacy.sections.third_party.content') }}</p>
            </div>

            <div class="legal-card">
                <h2>6. {{ __('pages/static/privacy.sections.your_rights.title') }}</h2>
                <p>{{ __('pages/static/privacy.sections.your_rights.content') }}</p>
                <ul>
                    @foreach (__('pages/static/privacy.sections.your_rights.items') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="legal-card">
                <h2>7. {{ __('pages/static/privacy.sections.contact.title') }}</h2>
                <p>{{ __('pages/static/privacy.sections.contact.content') }}</p>
                <p class="mt-4">
                    <span class="text-red-400">{{ __('pages/static/privacy.sections.contact.email_label') }}</span> {{ __('pages/static/privacy.sections.contact.email_value') }}<br>
                    <span class="text-red-400">{{ __('pages/static/privacy.sections.contact.response_time_label') }}</span> {{ __('pages/static/privacy.sections.contact.response_time_value') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection