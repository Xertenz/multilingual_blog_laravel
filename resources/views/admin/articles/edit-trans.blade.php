@extends("layouts.admin.master")
@section('title', __('pages/admin/articles.edit_translation_title'))

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/components/article-trans-add-edit.css'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .form-card {
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .input-field {
            transition: all 0.2s ease;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0.6rem 0.875rem;
            width: 100%;
            outline: none;
            font-size: 0.875rem;
            color: #1e293b;
        }
        select.input-field {
            appearance: none;
        }
        .input-field:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }
        .input-field.error {
            border-color: #ef4444;
            background-color: #fef2f2;
        }
        .input-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.35rem;
        }
        .input-label .required {
            color: #ef4444;
            margin-left: 0.15rem;
        }
        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .btn-primary {
            background: #4f46e5;
            color: white;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        .btn-primary:hover {
            background: #4338ca;
        }
        .btn-secondary {
            background: white;
            color: #475569;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        .btn-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }
        .section-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.25rem;
            border: 1px solid #e2e8f0;
            margin-bottom: 1rem;
        }
        .section-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.75rem;
        }
        .section-icon {
            width: 1.25rem;
            height: 1.25rem;
            color: #6366f1;
        }
        .alert-error {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            border-radius: 8px;
            padding: 0.875rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #991b1b;
            font-size: 0.875rem;
        }
    </style>
@endpush

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-3xl">

    <!-- Compact Header -->
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/articles.edit_translation_heading') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/articles.edit_translation_subtitle', ['id' => $article_trans->id]) }}</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs">
            &larr; {{ __('pages/admin/articles.back_to_articles') }}
        </a>
    </div>

    @if(!empty($article_trans->rejection_reason))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3.5 mb-4 text-sm">
            <div class="font-semibold mb-1">Rejection Reason</div>
            <p class="text-xs leading-relaxed">{{ $article_trans->rejection_reason }}</p>
        </div>
    @endif

    <!-- Form Card -->
    <div class="form-card">
        <div class="p-6">
            <form action="{{route('admin.articles-trans.update', $article_trans->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Language Error Alert -->
                @error('language_exists')
                    <div class="alert-error">
                        <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{$message}}</span>
                    </div>
                @enderror

                <!-- Language & Slug Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    @php
                        $supportedLocales = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales();
                        $takenLocales = $article_trans->article
                            ? $article_trans->article->translations
                                ->where('id', '!=', $article_trans->id)
                                ->pluck('locale')
                                ->toArray()
                            : [];
                        $selectedLocale = old('locale', $article_trans->locale);
                    @endphp

                    <div>
                        <label for="locale" class="input-label">
                            {{ __('pages/admin/articles.language') }} <span class="required">*</span>
                        </label>
                        <div class="relative">
                            <select name="locale" id="locale" class="input-field cursor-pointer pr-10 @error('locale') error @enderror">
                                <option value="">{{ __('pages/admin/articles.select_language_placeholder') }}</option>
                                @foreach ($supportedLocales as $code => $props)
                                    @php $isTaken = in_array($code, $takenLocales, true); @endphp
                                    <option value="{{ $code }}"
                                            {{ $selectedLocale === $code ? 'selected' : '' }}
                                            {{ $isTaken ? 'disabled' : '' }}>
                                        {{ $props['native'] }}
                                        @if($isTaken) — {{ __('pages/admin/articles.language_already_exists') }} @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        @error('locale')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="input-label">
                            {{ __('pages/admin/articles.slug') }} <span class="required">*</span>
                        </label>
                        <input type="text" name="slug" value="{{old('slug', $article_trans->slug)}}"
                               class="input-field @error('slug') error @enderror"
                               placeholder="{{ __('pages/admin/articles.slug_placeholder') }}" autocomplete="off">
                        @error('slug')
                            <div class="error-message">{{$message}}</div>
                        @enderror
                    </div>
                </div>

                <!-- Translation Publication Status Section -->
                <div class="section-card">
                    <div class="section-title">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ __('pages/admin/articles.publication_status') }}</span>
                    </div>

                    @hasanyrole('super-admin|editor')
                        <div>
                            <label for="status" class="input-label">{{ __('pages/admin/articles.translation_status') }} <span class="required">*</span></label>
                            <div class="relative">
                                <select name="status" id="status" class="input-field cursor-pointer pr-10">
                                    <option value="draft" {{ old('status', $article_trans->status?->value) == 'draft' ? 'selected' : '' }}>{{ __('pages/admin/articles.status_draft') }}</option>
                                    <option value="pending" {{ old('status', $article_trans->status?->value) == 'pending' ? 'selected' : '' }}>{{ __('pages/admin/articles.status_pending') }}</option>
                                    <option value="published" {{ old('status', $article_trans->status?->value) == 'published' ? 'selected' : '' }}>{{ __('pages/admin/articles.status_published') }}</option>
                                    <option value="rejected" {{ old('status', $article_trans->status?->value) == 'rejected' ? 'selected' : '' }}>
                                        {{ __('pages/admin/articles.status_rejected') }}
                                    </option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                            @error('status')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    @else
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 flex items-center gap-3">
                            <input type="hidden" name="status" value="pending">
                            <svg class="w-5 h-5 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div>
                                <span class="text-xs font-semibold text-amber-800 block">{{ __('pages/admin/articles.pending_review_edit_trans_notice_title', ['status' => ucfirst((string) $article_trans->status?->value)]) }}</span>
                                <span class="text-[11px] text-amber-600">{{ __('pages/admin/articles.pending_review_edit_trans_notice') }}</span>
                            </div>
                        </div>
                    @endhasanyrole
                </div>

                <!-- SEO Meta Data Section -->
                <div class="section-card">
                    <div class="section-title">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>{{ __('pages/admin/articles.seo_meta_data') }}</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div>
                            <label for="meta_title" class="input-label">{{ __('pages/admin/articles.meta_title') }}</label>
                            <input type="text" name="meta_title" value="{{old('meta_title', $article_trans->meta_title)}}"
                                   class="input-field @error('meta_title') error @enderror"
                                   placeholder="{{ __('pages/admin/articles.meta_title_placeholder') }}" autocomplete="off">
                            @error('meta_title')
                                <div class="error-message">{{$message}}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="meta_description" class="input-label">{{ __('pages/admin/articles.meta_description') }}</label>
                            <textarea name="meta_description" id="meta_description" rows="3"
                                      class="input-field resize-none @error('meta_description') error @enderror"
                                      placeholder="{{ __('pages/admin/articles.meta_description_placeholder') }}">{{old('meta_description', $article_trans->meta_description)}}</textarea>
                            @error('meta_description')
                                <div class="error-message">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Article Gallery -->
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-600">{{ __('pages/admin/articles.article_gallery') }}</span>
                    <livewire:admin.content-gallery
                        :model-type="\App\Models\Article::class"
                        :model-id="$article_trans->article_id"
                        collection="content_imgs"
                        :key="'trans-edit-gallery-article-'.$article_trans->article_id"
                    />
                </div>

                <!-- Content Section -->
                <div class="section-card">
                    <div class="section-title">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>{{ __('pages/admin/articles.content') }}</span>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="input-label">
                            {{ __('pages/admin/articles.article_title') }} <span class="required">*</span>
                        </label>
                        <input type="text" name="title" value="{{old('title', $article_trans->title)}}"
                               class="input-field @error('title') error @enderror"
                               placeholder="{{ __('pages/admin/articles.article_title_placeholder') }}" autocomplete="off">
                        @error('title')
                            <div class="error-message">{{$message}}</div>
                        @enderror
                    </div>

                    <x-article-location-shortcode-picker :article="$article_trans->article" />

                    <div>
                        <label for="description" class="input-label">
                            {{ __('pages/admin/articles.content') }} <span class="required">*</span>
                        </label>
                        <textarea name="description" id="description" rows="8"
                                  class="input-field resize-y @error('description') error @enderror"
                                  placeholder="{{ __('pages/admin/articles.content_placeholder') }}">{{old('description', $article_trans->description)}}</textarea>
                        @error('description')
                            <div class="error-message">{{$message}}</div>
                        @enderror
                    </div>
                </div>

                @include('admin.partials.faqs-repeater', [
                    'faqs' => $article_trans->faqs ?? [],
                    'namePrefix' => 'faqs',
                    'variant' => 'input-field',
                ])

                <input type="hidden" name="article_id" value="{{$article_trans->article_id}}" />

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.articles.index') }}" class="btn-secondary">
                        {{ __('pages/admin/articles.cancel') }}
                    </a>
                    <button type="submit" class="btn-primary">
                        {{ __('pages/admin/articles.update_translation') }} &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <x-tinymce-gallery-editor
        selector="#description"
        :images="$article_content_imgs"
        :modal-title="__('pages/admin/articles.article_gallery')"
        :default-alt="__('pages/admin/articles.article_image_alt')"
        wrapper-class="article-image-wrapper"
    />

    @vite(['resources/js/components/faqs-repeater.js'])

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.showToast === 'function') {
                @if(session('error'))
                    window.showToast({
                        icon: 'error',
                        title: @json(__('pages/admin/articles.toast_error')),
                        text: @json(session('error')),
                    });
                @elseif(session('warning'))
                    window.showToast({
                        icon: 'warning',
                        title: @json(__('pages/admin/articles.toast_warning')),
                        text: @json(session('warning')),
                    });
                @elseif($errors->any())
                    window.showToast({
                        icon: 'error',
                        title: @json(__('pages/admin/articles.toast_validation_error')),
                        text: @json($errors->first()),
                    });
                @endif
            }
        });
    </script>

@endpush