@extends('layouts.admin.master')
@section('title', __('pages/admin/articles.edit_article'))

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-2xl">

    <!-- Compact Header -->
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/articles.edit_article') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/articles.edit_article_subtitle', ['id' => $article->id]) }}</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs">
            &larr; {{ __('pages/admin/articles.back_to_articles') }}
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">

        <!-- Form Body -->
        <div class="p-6">
            <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" id="articleForm" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Category Selection -->
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label for="category_id" class="block text-xs font-semibold text-slate-600 mb-1.5">
                        {{ __('pages/admin/articles.choose_category') }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="category_id" id="category_id"
                                class="w-full rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 px-3 pr-10 outline-none transition bg-white cursor-pointer @error('category_id') border-red-500 bg-red-50/50 @enderror">
                            <option value="" disabled>{{ __('pages/admin/articles.select_category_placeholder') }}</option>
                            @foreach ($cats as $cat)
                                @php
                                    $catTitle = $cat->currentTranslation?->name
                                        ?? $cat->translations->first()?->name
                                        ?? $cat->label;
                                @endphp
                                <option value="{{ $cat->id }}" {{ old('category_id', $article->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $catTitle }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    @error('category_id')
                        <div class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Article Internal Title Section -->
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label for="label" class="block text-xs font-semibold text-slate-600 mb-1.5">
                        {{ __('pages/admin/articles.internal_title') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="label"
                           id="label"
                           value="{{ old('label', $article->label) }}"
                           class="w-full rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 px-3 outline-none transition @error('label') border-red-500 bg-red-50/50 @enderror"
                           placeholder="{{ __('pages/admin/articles.internal_title_placeholder') }}"
                           autocomplete="off">
                    @error('label')
                        <div class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                    <p class="text-[11px] text-slate-400 mt-1">{{ __('pages/admin/articles.internal_title_hint') }}</p>
                </div>

                <!-- Publication Status Section -->
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('pages/admin/articles.publication_status') }}</label>

                    @can('publish-articles')
                        <div class="relative">
                            <select name="status" id="status"
                                    class="w-full rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 px-3 pr-10 outline-none transition bg-white cursor-pointer">
                                <option value="draft" {{ old('status', $article->status?->value) == 'draft' ? 'selected' : '' }}>{{ __('pages/admin/articles.status_draft') }}</option>
                                <option value="pending" {{ old('status', $article->status?->value) == 'pending' ? 'selected' : '' }}>{{ __('pages/admin/articles.status_pending') }}</option>
                                <option value="published" {{ old('status', $article->status?->value) == 'published' ? 'selected' : '' }}>{{ __('pages/admin/articles.status_published') }}</option>
                            </select>
                        </div>
                    @else
                        <div class="flex items-center justify-between bg-amber-50 p-3 rounded-xl border border-amber-200">
                            <input type="hidden" name="status" value="pending">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <div>
                                    <span class="text-xs font-semibold text-amber-800 block">{{ __('pages/admin/articles.pending_review_notice_title') }}</span>
                                    <span class="text-[11px] text-amber-600">{{ __('pages/admin/articles.pending_review_edit_article_notice', ['status' => strtoupper((string) $article->status?->value)]) }}</span>
                                </div>
                            </div>
                        </div>
                    @endcan
                </div>

                <!-- Case Status -->
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label for="case_status" class="block text-xs font-semibold text-slate-600 mb-1.5">
                        {{ __('pages/admin/articles.case_status') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="case_status" id="case_status"
                            class="w-full rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 px-3 outline-none transition bg-white cursor-pointer @error('case_status') border-red-500 bg-red-50/50 @enderror">
                        @foreach (\App\Enums\CaseStatus::cases() as $caseStatus)
                            <option value="{{ $caseStatus->value }}" {{ old('case_status', $article->case_status?->value) === $caseStatus->value ? 'selected' : '' }}>
                                {{ $caseStatus->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('case_status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Featured Image Upload (Optional) -->
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                        {{ __('pages/admin/articles.featured_image') }} <span class="text-slate-400 font-normal">({{ __('pages/admin/articles.optional') }})</span>
                    </label>

                    @if($article->hasMedia('featured_imgs'))
                    <div id="currentImageWrapper" class="flex items-center justify-between bg-slate-50 px-3 py-2 rounded-lg border border-slate-200 mb-3">
                        <span class="text-xs text-slate-600 font-medium">{{ __('pages/admin/articles.current_image_exists') }}</span>
                    </div>
                    @endif

                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:border-indigo-500 transition cursor-pointer bg-slate-50" id="uploadArea">
                        <input type="file" name="featured_img" id="featured_img" class="hidden" accept="image/*">
                        <svg class="w-7 h-7 mx-auto text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-slate-600 text-xs font-medium">{{ __('pages/admin/articles.upload_new_click_or_drag') }}</p>
                        <p class="text-slate-400 text-[11px] mt-0.5">{{ __('pages/admin/articles.upload_image_requirements') }}</p>
                        <img id="imagePreview" class="max-w-[140px] max-h-[100px] mx-auto mt-2 rounded-lg shadow-2xs hidden" src="#" alt="{{ __('pages/admin/articles.image_preview') }}">
                    </div>
                    @error('featured_img')
                        <div class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                @php
                    $selectedTags = old('tags', $article->tags->pluck('id')->toArray());
                @endphp

                <!-- Article Tags Checkboxes -->
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                        {{ __('pages/admin/articles.tags') }} <span class="text-slate-400 font-normal">({{ __('pages/admin/articles.optional') }})</span>
                    </label>
                    <div class="flex flex-wrap gap-2 p-3 bg-slate-50 rounded-lg border border-slate-200 max-h-44 overflow-y-auto">
                        @forelse ($tags as $tag)
                            @php
                                $tagTitle = $tag->currentTranslation?->name
                                    ?? $tag->translations->first()?->name
                                    ?? $tag->label;
                            @endphp
                            <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer bg-white px-2.5 py-1.5 rounded-md border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition select-none">
                                <input type="checkbox"
                                    name="tags[]"
                                    value="{{ $tag->id }}"
                                    {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>{{ $tagTitle }}</span>
                                <span class="text-[10px] text-slate-400">({{ $tag->label }})</span>
                            </label>
                        @empty
                            <span class="text-xs text-slate-400">{{ __('pages/admin/articles.no_tags_available') }}</span>
                        @endforelse
                    </div>
                    @error('tags')
                        <div class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                    @error('tags.*')
                        <div class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.articles.index') }}" class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-xl border border-slate-300 hover:bg-slate-50 transition text-sm">
                        {{ __('pages/admin/articles.cancel') }}
                    </a>
                    <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-xl hover:bg-indigo-700 transition text-sm shadow-2xs">
                        {{ __('pages/admin/articles.update_article') }} &rarr;
                    </button>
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
        const currentImageWrapper = document.getElementById('currentImageWrapper');

        if(uploadArea && fileInput) {
            uploadArea.addEventListener('click', () => fileInput.click());

            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('border-indigo-500', 'bg-indigo-50/50');
            });

            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('border-indigo-500', 'bg-indigo-50/50');
            });

            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('border-indigo-500', 'bg-indigo-50/50');
                if (e.dataTransfer.files.length > 0) {
                    fileInput.files = e.dataTransfer.files;
                    handleImagePreview(e.dataTransfer.files[0]);
                }
            });

            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    handleImagePreview(this.files[0]);
                }
            });
        }

        function handleImagePreview(file) {
            if (currentImageWrapper) {
                currentImageWrapper.style.display = 'none';
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
                const uploadText = uploadArea.querySelector('p');
                if (uploadText) uploadText.textContent = file.name;
            }
            reader.readAsDataURL(file);
        }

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