@extends("layouts.admin.master")
@section('title', __('pages/admin/media_summaries.page_title_create'))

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
@endphp

<div class="container mx-auto pb-8 px-4 max-w-2xl">
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/media_summaries.page_heading_create') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/media_summaries.page_subtitle_create') }}</p>
        </div>
        <a href="{{ route('admin.media-summaries.index') }}" class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs whitespace-nowrap">
            {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/media_summaries.back_to_media_summaries') }}
        </a>
    </div>

    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.media-summaries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.internal_title') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="label" value="{{ old('label') }}"
                           class="w-full rounded-lg border border-slate-300 focus:border-indigo-500 text-sm py-2 px-3 @error('label') border-red-500 @enderror"
                           placeholder="{{ __('pages/admin/media_summaries.internal_title_placeholder') }}" autocomplete="off">
                    @error('label') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    <p class="text-[11px] text-slate-400 mt-1">{{ __('pages/admin/media_summaries.internal_title_hint') }}</p>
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
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                        <input type="number" name="release_year" value="{{ old('release_year') }}" min="1880" max="2100"
                               class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3">
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.imdb_rating') }}</label>
                        <input type="number" step="0.1" name="imdb_rating" value="{{ old('imdb_rating') }}" min="0" max="10"
                               class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3">
                    </div>
                </div>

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
                                    {{ is_array(old('tags')) && in_array($tag->id, old('tags')) ? 'checked' : '' }}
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
                    <select name="status" class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 bg-white">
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
                        <p class="text-[11px] text-amber-700 mt-1.5">
                            {{ __('pages/admin/media_summaries.pending_review_create_notice') }}
                        </p>
                    @endunless
                    @error('status') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/media_summaries.featured_image') }} <span class="text-red-500">*</span></label>
                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:border-indigo-500 transition cursor-pointer bg-slate-50" id="uploadArea">
                        <input type="file" name="featured_img" id="featured_img" class="hidden" accept="image/*">
                        <svg class="w-7 h-7 mx-auto text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="text-slate-600 text-xs font-medium">{{ __('pages/admin/media_summaries.upload_click_or_drag') }}</p>
                        <p class="text-slate-400 text-[11px] mt-0.5">{{ __('pages/admin/media_summaries.upload_formats_hint') }}</p>
                        <img id="imagePreview" class="max-w-[140px] max-h-[100px] mx-auto mt-2 rounded-lg hidden" src="#" alt="{{ __('pages/admin/media_summaries.preview_alt') }}">
                    </div>
                    @error('featured_img') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.media-summaries.index') }}" class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">{{ __('pages/admin/media_summaries.cancel') }}</a>
                    <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700 text-sm cursor-pointer">{{ __('pages/admin/media_summaries.save_and_continue') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}</button>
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