@extends('layouts.admin.master')
@section('title', __('pages/admin/media_summaries.page_title_edit'))

@section('content')
@php
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
    $canModerate = auth()->user()?->hasRole(['super-admin', 'editor']) ?? false;
    $allowedStatuses = $canModerate
        ? \App\Enums\ContentStatus::cases()
        : array_values(array_filter(
            \App\Enums\ContentStatus::cases(),
            fn($s) => in_array($s->value, ['draft', 'pending'], true)
        ));

    $currentStatusVal = $mediaSummary->status instanceof \App\Enums\ContentStatus
        ? $mediaSummary->status->value
        : (string) ($mediaSummary->status ?? \App\Enums\ContentStatus::DRAFT->value);

    $canEditStatus = $canModerate || in_array($currentStatusVal, ['draft', 'pending'], true);

    $statusOptions = collect($allowedStatuses)->keyBy(fn($s) => $s->value);
    $selectedStatusVal = old('status', $currentStatusVal);
    $selectedEnum = \App\Enums\ContentStatus::tryFrom($selectedStatusVal);
    if ($selectedEnum && !$statusOptions->has($selectedEnum->value)) {
        $statusOptions->put($selectedEnum->value, $selectedEnum);
    }
    $statusOptions = $statusOptions->values();
@endphp

<div class="container mx-auto pb-8 px-4 max-w-2xl">
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/media_summaries.page_heading_edit') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/media_summaries.page_subtitle_edit', ['id' => $mediaSummary->id]) }}</p>
        </div>
        <a href="{{ route('admin.media-summaries.index') }}" class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs whitespace-nowrap">
            {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/media_summaries.back') }}
        </a>
    </div>

    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.media-summaries.update', $mediaSummary->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')

                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.label') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="label" value="{{ old('label', $mediaSummary->label) }}"
                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 @error('label') border-red-500 @enderror">
                    @error('label') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                            {{ __('pages/admin/media_summaries.category') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id"
                                class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 bg-white @error('category_id') border-red-500 @enderror">
                            <option value="">{{ __('pages/admin/media_summaries.select_category_placeholder') }}</option>
                            @foreach($categories as $category)
                                @php
                                    $catName = $category->translations->firstWhere('locale', app()->getLocale())?->name
                                        ?? $category->translations->first()?->name
                                        ?? $category->label;
                                @endphp
                                <option value="{{ $category->id }}" {{ old('category_id', $mediaSummary->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $catName }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.release_year') }}</label>
                        <input type="number" name="release_year" value="{{ old('release_year', $mediaSummary->release_year) }}" min="1880" max="2100"
                               class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3">
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.imdb_rating') }}</label>
                        <input type="number" step="0.1" name="imdb_rating" value="{{ old('imdb_rating', $mediaSummary->imdb_rating) }}" min="0" max="10"
                               class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3">
                    </div>
                </div>

                @php
                    $selectedTags = is_array(old('tags'))
                        ? old('tags')
                        : $mediaSummary->tags->pluck('id')->toArray();
                @endphp
                <!-- Tags Checkboxes -->
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.tags') }}</label>
                    <div class="flex flex-wrap gap-2 p-3 bg-slate-50 rounded-lg border border-slate-200 max-h-44 overflow-y-auto">
                        @forelse($tags as $tag)
                            @php
                                $tagName = $tag->translations->firstWhere('locale', app()->getLocale())?->name
                                    ?? $tag->translations->first()?->name
                                    ?? $tag->label;
                            @endphp
                            <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer bg-white px-2.5 py-1.5 rounded-md border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition select-none">
                                <input type="checkbox"
                                    name="tags[]"
                                    value="{{ $tag->id }}"
                                    {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>{{ $tagName }}</span>
                            </label>
                        @empty
                            <span class="text-xs text-slate-400">{{ __('pages/admin/media_summaries.no_tags_available') }}</span>
                        @endforelse
                    </div>
                    @error('tags')
                        <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                    @error('tags.*')
                        <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.publication_status') }}</label>
                    <select name="status"
                            @unless($canEditStatus) disabled @endunless
                            class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 {{ $canEditStatus ? 'bg-white' : 'bg-slate-100 text-slate-600 cursor-not-allowed' }}">
                        @foreach($statusOptions as $statusCase)
                            @php
                                $statusText = match($statusCase->value) {
                                    'published' => __('pages/admin/media_summaries.status_published'),
                                    'pending'   => __('pages/admin/media_summaries.status_pending'),
                                    'rejected'  => __('pages/admin/media_summaries.status_rejected'),
                                    default     => __('pages/admin/media_summaries.status_draft'),
                                };
                            @endphp
                            <option value="{{ $statusCase->value }}" {{ $selectedStatusVal === $statusCase->value ? 'selected' : '' }}>
                                {{ $statusText }}
                            </option>
                        @endforeach
                    </select>
                    @unless($canEditStatus)
                        <input type="hidden" name="status" value="{{ $currentStatusVal }}">
                        <p class="text-[11px] text-amber-700 mt-1.5">
                            {{ __('pages/admin/media_summaries.pending_review_update_notice') }}
                        </p>
                    @endunless
                    @error('status') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.featured_image') }} <span class="text-slate-400 font-normal">{{ __('pages/admin/media_summaries.optional') }}</span></label>
                    @if($mediaSummary->hasMedia('featured_imgs'))
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ $mediaSummary->getFirstMediaUrl('featured_imgs', 'thumb') }}" class="w-14 h-14 object-cover rounded-lg border" alt="{{ __('pages/admin/media_summaries.current_cover') }}">
                            <span class="text-xs text-slate-500">{{ __('pages/admin/media_summaries.current_cover') }}</span>
                        </div>
                    @endif
                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:border-indigo-500 transition cursor-pointer bg-slate-50" id="uploadArea">
                        <input type="file" name="featured_img" id="featured_img" class="hidden" accept="image/*">
                        <p class="text-slate-600 text-xs font-medium">{{ __('pages/admin/media_summaries.upload_click_new_or_drag') }}</p>
                        <img id="imagePreview" class="max-w-[140px] max-h-[100px] mx-auto mt-2 rounded-lg hidden" src="#" alt="{{ __('pages/admin/media_summaries.preview_alt') }}">
                    </div>
                    @error('featured_img') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.media-summaries.index') }}" class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">{{ __('pages/admin/media_summaries.cancel') }}</a>
                    <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700 text-sm cursor-pointer">{{ __('pages/admin/media_summaries.update_media_summary') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('featured_img');
        const imagePreview = document.getElementById('imagePreview');
        if (uploadArea && fileInput) {
            uploadArea.addEventListener('click', () => fileInput.click());
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }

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