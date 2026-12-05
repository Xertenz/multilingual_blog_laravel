@extends('layouts.admin.master')

@section('title', 'Edit Game')

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-2xl">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Edit Game</h1>
            <p class="text-xs text-slate-500">Update game metadata (ID: {{ $game->id }})</p>
        </div>
        <a href="{{ route('admin.games.index') }}" class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs">
            &larr; Back to Games
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <div class="p-6">
            <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Category --}}
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label for="category_id" class="block text-xs font-semibold text-slate-600 mb-1.5">
                        Choose Category <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" id="category_id"
                            class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none @error('category_id') border-red-500 @enderror">
                        <option value="" disabled>-- Select a category --</option>
                        @foreach ($cats as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $game->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ optional($cat->translations->where('locale', app()->getLocale())->first())->name ?? $cat->label }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Label --}}
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label for="label" class="block text-xs font-semibold text-slate-600 mb-1.5">
                        Label <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="label" id="label" value="{{ old('label', $game->label) }}"
                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none @error('label') border-red-500 @enderror"
                           autocomplete="off">
                    @error('label') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Unique internal identifier (not shown to visitors).</p>
                </div>

                {{-- Developer & Year --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Developer / Studio</label>
                        <input type="text" name="developer" value="{{ old('developer', $game->developer) }}"
                               class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none">
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Published Year</label>
                        <input type="number" name="published_year" value="{{ old('published_year', $game->published_year) }}"
                               min="1900" max="{{ date('Y') + 1 }}"
                               class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none">
                    </div>
                </div>
            
                {{-- Publication Status --}}
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Publication Status</label>
                    @can('publish-articles')
                        @php $statusVal = old('status', $game->status?->value); @endphp
                        <select name="status" class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 bg-white">
                            <option value="draft" {{ $statusVal === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="pending" {{ $statusVal === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="published" {{ $statusVal === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    @else
                        <input type="hidden" name="status" value="pending">
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                            Status: Pending Review on update.
                        </div>
                    @endcan
                </div>

                {{-- Featured Image --}}
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                        Featured Image <span class="text-slate-400 text-xs font-normal">(Optional)</span>
                    </label>

                    @if($game->hasMedia('cover_imgs'))
                        <div id="currentImageWrapper" class="flex items-center gap-3 mb-3 p-2.5 bg-slate-50 rounded-xl border border-slate-200">
                            <img src="{{ $game->getFirstMediaUrl('cover_imgs', 'thumb') }}"
                                 alt="Current Cover"
                                 class="w-16 h-20 object-cover rounded-lg border border-slate-200">
                            <div>
                                <p class="text-xs font-semibold text-slate-700">Current Cover Image</p>
                                <p class="text-[11px] text-slate-400">Upload a new image below to replace it</p>
                            </div>
                        </div>
                    @endif

                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:border-indigo-500 transition cursor-pointer bg-slate-50" id="uploadArea">
                        <input type="file" name="featured_img" id="featured_img" class="hidden" accept="image/*">
                        <svg class="w-7 h-7 mx-auto text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-slate-600 text-xs font-medium">Click to upload new image or drag & drop</p>
                        <p class="text-slate-400 text-[11px] mt-0.5">PNG, JPG, WebP up to 5MB</p>
                        <img id="imagePreview" class="max-w-[140px] max-h-[100px] mx-auto mt-2 rounded-lg hidden" src="#" alt="Preview">
                    </div>
                    @error('featured_img') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Tags Checkboxes --}}
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Game Tags</label>
                    @php
                        $selectedTags = old('tags', $game->tags->pluck('id')->toArray());
                    @endphp
                    <div class="flex flex-wrap gap-2 p-3 bg-slate-50 rounded-lg border border-slate-200 max-h-44 overflow-y-auto">
                        @forelse ($tags as $tag)
                            @php
                                $tagName = optional($tag->translations->where('locale', app()->getLocale())->first())->name ?? $tag->label;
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
                            <span class="text-xs text-slate-400">No tags available.</span>
                        @endforelse
                    </div>
                    @error('tags')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                    @error('tags.*')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.games.index') }}" class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-sm">Cancel</a>
                    <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700 text-sm shadow-2xs">Update Game &rarr;</button>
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

        if (uploadArea && fileInput) {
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
            // إخفاء رسالة الصورة الحالية عند اختيار صورة جديدة
            if (currentImageWrapper) {
                currentImageWrapper.style.display = 'none';
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush