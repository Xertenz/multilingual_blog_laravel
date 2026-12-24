@extends("layouts.admin.master")
@section('title', __('pages/admin/media_summaries.page_title_trans_create'))

@push('styles')
    @vite(['resources/css/components/article-trans-add-edit.css'])
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .form-card { background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,.05); border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; }
        .input-field { transition: all .2s; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: .6rem .875rem; width: 100%; outline: none; font-size: .875rem; color: #1e293b; }
        select.input-field { appearance: none; }
        .input-field:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.12); }
        .input-field.error { border-color: #ef4444; background-color: #fef2f2; }
        .input-label { display: block; font-size: .8125rem; font-weight: 600; color: #475569; margin-bottom: .35rem; }
        .input-label .required { color: #ef4444; margin-inline-start: .15rem; }
        .error-message { color: #ef4444; font-size: .75rem; margin-top: .25rem; }
        .btn-primary { background: #4f46e5; color: #fff; font-weight: 600; padding: .6rem 1.5rem; border-radius: 10px; border: none; cursor: pointer; font-size: .875rem; }
        .btn-primary:hover { background: #4338ca; }
        .btn-secondary { background: #fff; color: #475569; font-weight: 600; padding: .6rem 1.5rem; border-radius: 10px; border: 1px solid #cbd5e1; font-size: .875rem; }
        .section-card { background: #fff; border-radius: 12px; padding: 1.25rem; border: 1px solid #e2e8f0; margin-bottom: 1rem; }
        .section-title { display: flex; align-items: center; gap: .5rem; font-size: .95rem; font-weight: 600; color: #1e293b; margin-bottom: .75rem; }
        .section-icon { width: 1.25rem; height: 1.25rem; color: #6366f1; }
        .alert-error { background-color: #fef2f2; border-inline-start: 4px solid #ef4444; border-radius: 8px; padding: .875rem; margin-bottom: 1rem; color: #991b1b; font-size: .875rem; }
    </style>
@endpush

@section('content')
@php
    $supportedLocales = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales();
    $existingLocales = $mediaSummary->translations->pluck('locale')->toArray();
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
    $canModerate = auth()->user()?->hasRole(['super-admin', 'editor']) ?? false;
    $allowedStatuses = $canModerate
        ? \App\Enums\ContentStatus::cases()
        : array_values(array_filter(
            \App\Enums\ContentStatus::cases(),
            fn($s) => in_array($s->value, ['draft', 'pending'], true)
        ));
@endphp

<div class="container mx-auto pb-8 px-4 max-w-3xl">
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/media_summaries.page_heading_trans_create') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/media_summaries.page_subtitle_for_label', ['label' => $mediaSummary->label]) }}</p>
        </div>
        <a href="{{ route('admin.media-summaries.index') }}" class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg whitespace-nowrap">
            {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/media_summaries.back') }}
        </a>
    </div>

    <div class="form-card">
        <div class="p-6">
            <form action="{{ route('admin.media-summaries-trans.store') }}" method="POST">
                @csrf

                @error('language_exists')
                    <div class="alert-error"><span>{{ $message }}</span></div>
                @enderror

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="locale" class="input-label">{{ __('pages/admin/media_summaries.language') }} <span class="required">*</span></label>
                        <div class="relative">
                            <select name="locale" id="locale" class="input-field cursor-pointer pe-10 @error('locale') error @enderror">
                                <option value="">{{ __('pages/admin/media_summaries.select_language_placeholder') }}</option>
                                @foreach ($supportedLocales as $code => $props)
                                    @php $isTaken = in_array($code, $existingLocales); @endphp
                                    <option value="{{ $code }}" {{ old('locale', $selectedLocale ?? '') === $code ? 'selected' : '' }} {{ $isTaken ? 'disabled' : '' }}>
                                        {{ $props['native'] }}@if($isTaken) — {{ __('pages/admin/media_summaries.language_exists') }} @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('locale') <div class="error-message">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="slug" class="input-label">{{ __('pages/admin/media_summaries.slug') }} <span class="required">*</span></label>
                        <input type="text" name="slug" value="{{ old('slug') }}" class="input-field @error('slug') error @enderror" placeholder="{{ __('pages/admin/media_summaries.slug_placeholder') }}">
                        @error('slug') <div class="error-message">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-title">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ __('pages/admin/media_summaries.publication_status') }}</span>
                    </div>
                    <select name="status" class="input-field cursor-pointer">
                        @foreach($allowedStatuses as $statusCase)
                            @php
                                $statusText = match($statusCase->value) {
                                    'published' => __('pages/admin/media_summaries.status_published'),
                                    'pending'   => __('pages/admin/media_summaries.status_pending'),
                                    'rejected'  => __('pages/admin/media_summaries.status_rejected'),
                                    default     => __('pages/admin/media_summaries.status_draft'),
                                };
                            @endphp
                            <option value="{{ $statusCase->value }}" {{ old('status', \App\Enums\ContentStatus::DRAFT->value) === $statusCase->value ? 'selected' : '' }}>
                                {{ $statusText }}
                            </option>
                        @endforeach
                    </select>
                    @unless($canModerate)
                        <p class="text-[11px] text-amber-700 mt-1.5">{{ __('pages/admin/media_summaries.pending_submit_notice') }}</p>
                    @endunless
                    @error('status') <div class="error-message">{{ $message }}</div> @enderror

                    @hasanyrole('super-admin|editor')
                        <div class="mt-3">
                            <label class="input-label">Rejection Reason — optional</label>
                            <textarea name="rejection_reason" rows="2" class="input-field resize-y"
                                      placeholder="Write rejection reason if status is rejected...">{{ old('rejection_reason') }}</textarea>
                            @error('rejection_reason') <div class="error-message">{{ $message }}</div> @enderror
                        </div>
                    @endhasanyrole
                </div>

                <div class="section-card">
                    <div class="section-title">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>{{ __('pages/admin/media_summaries.seo_meta_data') }}</span>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div>
                            <label class="input-label">{{ __('pages/admin/media_summaries.meta_title') }} <span class="required">*</span></label>
                            <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="input-field @error('meta_title') error @enderror">
                            @error('meta_title') <div class="error-message">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="input-label">{{ __('pages/admin/media_summaries.meta_description') }} <span class="required">*</span></label>
                            <textarea name="meta_description" rows="3" class="input-field resize-none @error('meta_description') error @enderror">{{ old('meta_description') }}</textarea>
                            @error('meta_description') <div class="error-message">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- Media Summary Gallery -->
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-600">{{ __('pages/admin/media_summaries.media_summary_gallery') }}</span>
                    <livewire:admin.content-gallery
                        :model-type="\App\Models\MediaSummary::class"
                        :model-id="$mediaSummary->id"
                        collection="content_imgs"
                        :key="'trans-create-gallery-media-summary-'.$mediaSummary->id"
                    />
                </div>

                <div class="section-card">
                    <div class="section-title">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>{{ __('pages/admin/media_summaries.content') }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="input-label">{{ __('pages/admin/media_summaries.title') }} <span class="required">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="input-field @error('title') error @enderror">
                        @error('title') <div class="error-message">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="input-label">{{ __('pages/admin/media_summaries.synopsis') }}</label>
                        <textarea name="synopsis" rows="4" class="input-field resize-y">{{ old('synopsis') }}</textarea>
                    </div>
                    <div>
                        <label class="input-label">{{ __('pages/admin/media_summaries.review_analysis') }}</label>
                        <textarea name="review_analysis" id="review_analysis" rows="8" class="input-field resize-y">{{ old('review_analysis') }}</textarea>
                    </div>
                </div>

                <!-- FAQs -->
                @include('admin.partials.faqs-repeater', [
                    'faqs' => [],
                    'namePrefix' => 'faqs',
                    'variant' => 'input-field',
                ])

                <input type="hidden" name="media_summary_id" value="{{ $mediaSummary->id }}" />

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.media-summaries.index') }}" class="btn-secondary">{{ __('pages/admin/media_summaries.cancel') }}</a>
                    <button type="submit" class="btn-primary">{{ __('pages/admin/media_summaries.create_translation') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <x-tinymce-gallery-editor
        selector="#review_analysis"
        :images="$summary_content_imgs"
        :modal-title="__('pages/admin/media_summaries.gallery_modal_title')"
        :default-alt="__('pages/admin/media_summaries.gallery_default_alt')"
        wrapper-class="media-summary-image-wrapper"
    />

    @vite(['resources/js/components/faqs-repeater.js'])

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.showToast === 'function') {
                @if(session('error'))
                    window.showToast({
                        icon: 'error',
                        title: @json(__('pages/admin/media_summaries.toast_error')),
                        text: @json(session('error')),
                    });
                @elseif($errors->any())
                    window.showToast({
                        icon: 'error',
                        title: @json(__('pages/admin/media_summaries.toast_validation_error')),
                        text: @json($errors->first()),
                    });
                @endif
            }
        });
    </script>

@endpush