@php
    $imgCount = count($images);
    $imgCountText = $imgCount === 1
        ? __('pages/admin/content_gallery.images_count_one', ['count' => $imgCount])
        : __('pages/admin/content_gallery.images_count_other', ['count' => $imgCount]);
    $uploadInputId = 'gallery-upload-' . md5($modelType . '-' . $modelId . '-' . $collection);
@endphp

<div>
    {{-- زر فتح المعرض --}}
    <button wire:click="openModal" type="button"
            class="show-gallery inline-flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 font-medium px-2.5 py-1 rounded-lg text-xs transition-colors cursor-pointer">
        <span>📷</span>
        <span class="font-semibold">{{ $imgCount }}</span>
    </button>

    {{-- المودال --}}
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4"
         wire:click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 w-full max-w-3xl overflow-hidden flex flex-col max-h-[85vh]">

            {{-- Header --}}
            <div class="flex items-center justify-between gap-3 px-6 py-4 bg-slate-50 border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <span class="text-base font-bold text-slate-800">{{ __('pages/admin/content_gallery.modal_title') }}</span>
                    <span class="bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                        {{ $imgCountText }}
                    </span>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <label for="{{ $uploadInputId }}"
                           class="cursor-pointer inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-xs px-3 py-2 rounded-lg shadow-sm transition-all whitespace-nowrap">
                        <span wire:loading.remove wire:target="uploadImage, newImage">{{ __('pages/admin/content_gallery.upload_image') }}</span>
                        <span wire:loading wire:target="uploadImage, newImage">{{ __('pages/admin/content_gallery.uploading') }}</span>
                        <input id="{{ $uploadInputId }}" type="file" wire:model="newImage" class="hidden" accept="image/*">
                    </label>

                    <button wire:click="closeModal" type="button"
                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-200 hover:bg-red-100 text-slate-600 hover:text-red-600 transition-colors cursor-pointer text-sm font-bold shrink-0">
                        &times;
                    </button>
                </div>
            </div>

            {{-- رسائل --}}
            @error('newImage')
                <div class="px-6 py-2 bg-red-50 text-red-600 text-xs border-b border-red-200">{{ $message }}</div>
            @enderror
            @error('deleteError')
                <div class="px-6 py-2 bg-red-50 text-red-600 text-xs border-b border-red-200">{{ $message }}</div>
            @enderror

            {{-- شبكة الصور --}}
            <div class="p-6 overflow-y-auto flex-1 bg-slate-50/50">
                @if($imgCount > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($images as $img)
                            <div wire:key="img-{{ $img['id'] }}"
                                 class="group relative bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs aspect-square flex items-center justify-center">
                                <img src="{{ $img['url'] }}" alt="{{ $img['name'] ?? __('pages/admin/content_gallery.gallery_image_alt') }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                     loading="lazy" />

                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity flex items-center justify-center">
                                    <button wire:key="delete-img-{{ $img['id'] }}"
                                            wire:click="deleteImage({{ $img['id'] }})"
                                            wire:confirm="{{ __('pages/admin/content_gallery.confirm_delete_image') }}"
                                            wire:loading.attr="disabled"
                                            type="button"
                                            class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg shadow-md transition-transform hover:scale-110 cursor-pointer text-xs font-medium flex items-center gap-1">
                                        &#128465; {{ __('pages/admin/content_gallery.delete') }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-slate-400 text-center">
                        <span class="text-4xl mb-2">&#128193;</span>
                        <p class="text-sm font-medium">{{ __('pages/admin/content_gallery.empty_title') }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ __('pages/admin/content_gallery.empty_subtitle') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>