@extends("layouts.admin.master")
@section('title', __('pages/admin/games.page_title_trans_edit'))

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/components/article-trans-add-edit.css'])
@endpush

@section('content')
@php
    $supportedLocales = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales();
    $existingLocales = $game->translations->pluck('locale')->toArray();
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

<div class="container mx-auto pb-8 px-4 max-w-3xl">
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/games.page_heading_trans_edit') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/games.page_subtitle_trans_edit', ['id' => $game_trans->id]) }}</p>
        </div>
        <a href="{{ route('admin.games.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs whitespace-nowrap">
            {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/games.back_to_games') }}
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.games-trans.update', $game_trans->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="game_id" value="{{ $game_trans->game_id }}" />

                <!-- Language & Slug Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="locale" class="block text-xs font-semibold text-slate-600 mb-1">
                            {{ __('pages/admin/games.language') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="locale" id="locale" class="w-full rounded-lg border border-slate-300 text-sm p-2.5">
                            @foreach ($supportedLocales as $code => $props)
                                @php
                                    $isTaken = in_array($code, $existingLocales) && $code !== $game_trans->locale;
                                @endphp
                                <option value="{{ $code }}"
                                        {{ old('locale', $game_trans->locale) === $code ? 'selected' : '' }}
                                        {{ $isTaken ? 'disabled' : '' }}>
                                    {{ $props['native'] }}@if($isTaken) — {{ __('pages/admin/games.language_already_exists') }} @endif
                                </option>
                            @endforeach
                        </select>
                        @error('locale') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-xs font-semibold text-slate-600 mb-1">
                            {{ __('pages/admin/games.slug') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="slug" value="{{ old('slug', $game_trans->slug) }}"
                               class="w-full rounded-lg border border-slate-300 text-sm p-2.5"
                               placeholder="{{ __('pages/admin/games.slug_placeholder') }}">
                        @error('slug') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Publication Status --}}
                <div class="border border-slate-200 p-4 rounded-xl bg-white mb-4">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/games.translation_status') }}</label>
                    @hasanyrole('super-admin|editor')
                        @php $currentStatus = old('status', $game_trans->status?->value); @endphp
                        <select name="status" class="w-full rounded-lg border border-slate-300 text-sm p-2.5">
                            <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>{{ __('pages/admin/games.status_draft') }}</option>
                            <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>{{ __('pages/admin/games.status_pending') }}</option>
                            <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>{{ __('pages/admin/games.status_published') }}</option>
                        </select>
                    @else
                        @php
                            $rawTransStatus = $game_trans->status?->value ?? (string) $game_trans->status;
                            $rawTransStatusLabel = match($rawTransStatus) {
                                'published' => __('pages/admin/games.status_published'),
                                'pending'   => __('pages/admin/games.status_pending'),
                                default     => __('pages/admin/games.status_draft'),
                            };
                        @endphp
                        <input type="hidden" name="status" value="pending">
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                            {{ __('pages/admin/games.pending_review_update_notice', ['status' => $rawTransStatusLabel]) }}
                        </div>
                    @endhasanyrole
                </div>

                <!-- Price & Affiliate -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border border-slate-200 p-4 rounded-xl bg-slate-50">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/games.affiliate_url') }}</label>
                        <input type="url" name="affiliate_url" value="{{ old('affiliate_url', $game_trans->affiliate_url) }}" class="w-full rounded-lg border border-slate-300 text-sm p-2" placeholder="{{ __('pages/admin/games.affiliate_url_placeholder') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/games.price') }}</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $game_trans->price) }}" class="w-full rounded-lg border border-slate-300 text-sm p-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/games.currency') }}</label>
                        <input type="text" name="currency" value="{{ old('currency', $game_trans->currency ?? 'USD') }}" class="w-full rounded-lg border border-slate-300 text-sm p-2">
                    </div>
                </div>

                <!-- SEO Meta Data -->
                <div class="border border-slate-200 p-4 rounded-xl bg-slate-50 mb-4">
                    <h3 class="text-xs font-bold text-slate-700 uppercase mb-3">{{ __('pages/admin/games.seo_meta_data') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/games.meta_title') }}</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title', $game_trans->meta_title) }}" class="w-full rounded-lg border border-slate-300 text-sm p-2">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/games.meta_description') }}</label>
                            <textarea name="meta_description" rows="2" class="w-full rounded-lg border border-slate-300 text-sm p-2 resize-none">{{ old('meta_description', $game_trans->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Game Gallery -->
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-600">{{ __('pages/admin/games.game_gallery') }}</span>
                    <livewire:admin.content-gallery
                        :model-type="\App\Models\Game::class"
                        :model-id="$game_trans->game_id"
                        collection="content_imgs"
                        :key="'trans-edit-gallery-game-'.$game_trans->game_id"
                    />
                </div>

                <!-- Content & Title Section with TinyMCE -->
                <div class="border border-slate-200 p-4 rounded-xl bg-white mb-4">
                    <div class="mb-4">
                        <label for="title" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/games.game_article_title') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $game_trans->title) }}" class="w-full rounded-lg border border-slate-300 text-sm p-2.5">
                        @error('title') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/games.rich_review_content') }} <span class="text-red-500">*</span></label>
                        <textarea name="content" id="description" rows="10" class="w-full rounded-lg border border-slate-300 text-sm p-2.5">{{ old('content', $game_trans->content) }}</textarea>
                        @error('content') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- FAQs -->
                @include('admin.partials.faqs-repeater', [
                    'faqs' => $game_trans->faqs ?? [],
                    'namePrefix' => 'faqs',
                    'variant' => 'utility',
                    'cardClass' => 'border border-slate-200 p-4 rounded-xl bg-slate-50 mb-4',
                    'titleClass' => 'text-xs font-bold text-slate-700 uppercase',
                ])

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.games.index') }}" class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-lg border border-slate-300 text-sm">{{ __('pages/admin/games.cancel') }}</a>
                    <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg text-sm cursor-pointer">{{ __('pages/admin/games.update_translation') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <x-tinymce-gallery-editor
        selector="#description"
        :images="$game_content_imgs"
        :modal-title="__('pages/admin/games.gallery_modal_title')"
        :default-alt="__('pages/admin/games.gallery_default_alt')"
        wrapper-class="game-image-wrapper"
    />

    @vite(['resources/js/components/faqs-repeater.js'])
@endpush