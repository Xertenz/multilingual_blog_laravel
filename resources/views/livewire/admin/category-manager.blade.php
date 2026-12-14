@php
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

<div>
    {{-- Header --}}
    <div class="flex justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ $pageTitle }}</h2>
            <p class="text-sm text-slate-500">{{ __('pages/admin/categories.page_subtitle', ['title' => $pageTitle]) }}</p>
        </div>
        <button wire:click="openCreateModal"
                type="button"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm flex items-center gap-2 whitespace-nowrap cursor-pointer">
            <span>{{ __('pages/admin/categories.add_new') }}</span>
        </button>
    </div>

    {{-- Section Filter Tabs & Search --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            <button type="button"
                    wire:click="$set('sectionFilter', '')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition cursor-pointer {{ $sectionFilter === '' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                {{ __('pages/admin/categories.all_sections') }}
            </button>
            @foreach($this->sections as $secKey => $secLabel)
                <button type="button"
                        wire:click="$set('sectionFilter', '{{ $secKey }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition cursor-pointer {{ $sectionFilter === $secKey ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    {{ $secLabel }}
                </button>
            @endforeach
        </div>

        <div class="w-full md:w-64">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="{{ __('pages/admin/categories.search_placeholder') }}"
                   class="w-full rounded-lg border border-slate-300 text-xs py-2 px-3 outline-none transition focus:border-indigo-500">
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4 w-16 text-start">{{ __('pages/admin/categories.col_id') }}</th>
                        <th class="py-3 px-4 w-20 text-start">{{ __('pages/admin/categories.col_image') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/categories.col_section') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/categories.col_label') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/categories.col_translations') }}</th>
                        <th class="py-3 px-4 w-20 text-start">{{ __('pages/admin/categories.col_order') }}</th>
                        <th class="py-3 px-4 w-32 text-start">{{ __('pages/admin/categories.col_status') }}</th>
                        <th class="py-3 px-4 text-end w-44">{{ __('pages/admin/categories.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70 transition-colors" wire:key="cat-row-{{ $item->id }}">
                            <td class="py-3 px-4 text-xs text-slate-500 whitespace-nowrap">#{{ $item->id }}</td>

                            {{-- Image --}}
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($item->getFirstMediaUrl('featured_imgs', 'thumb'))
                                    <img src="{{ $item->getFirstMediaUrl('featured_imgs', 'thumb') }}"
                                         class="w-12 h-10 object-cover rounded-lg border border-slate-200"
                                         alt="{{ $item->label }}">
                                @else
                                    <div class="w-12 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center">
                                        <span class="text-[10px] text-slate-400">{{ __('pages/admin/categories.no_image') }}</span>
                                    </div>
                                @endif
                            </td>

                            {{-- Section Badge --}}
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ $this->sections[$item->section] ?? $item->section }}
                                </span>
                            </td>

                            <td class="py-3 px-4 font-medium text-slate-800 whitespace-nowrap">{{ $item->label }}</td>

                            {{-- Translations --}}
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5 flex-nowrap">
                                    @foreach($supportedLocales as $code => $props)
                                        @php $trans = $item->translations->firstWhere('locale', $code); @endphp
                                        @if($trans)
                                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg"
                                                  title="{{ $trans->name }}">
                                                {{ strtoupper($code) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-red-50 text-red-400 border border-dashed border-red-200 rounded-lg"
                                                  title="{{ __('pages/admin/categories.missing_translation') }}">
                                                {{ strtoupper($code) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            {{-- Sort Order --}}
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                                {{ $item->sort_order }}
                            </td>

                            {{-- Status --}}
                            <td class="py-3 px-4 whitespace-nowrap">
                                <button wire:click="toggleActive({{ $item->id }})"
                                        type="button"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border transition-colors cursor-pointer
                                        {{ $item->is_active
                                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'
                                            : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200' }}"
                                        title="{{ $item->is_active ? __('pages/admin/categories.click_to_deactivate') : __('pages/admin/categories.click_to_activate') }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $item->is_active ? __('pages/admin/categories.status_active') : __('pages/admin/categories.status_inactive') }}
                                </button>
                            </td>

                            {{-- Actions --}}
                            <td class="py-3 px-4 text-end whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="openEditModal({{ $item->id }})"
                                            type="button"
                                            class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        {{ __('pages/admin/categories.edit') }}
                                    </button>
                                    <button wire:click="delete({{ $item->id }})"
                                            wire:confirm="{{ __('pages/admin/categories.confirm_delete') }}"
                                            type="button"
                                            class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        {{ __('pages/admin/categories.delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400 text-sm">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-3xl mb-2">📂</span>
                                    <p class="font-medium text-slate-600">{{ __('pages/admin/categories.empty_title', ['title' => $pageTitle]) }}</p>
                                    <button wire:click="openCreateModal" type="button"
                                            class="text-indigo-600 hover:underline text-xs font-medium mt-2 cursor-pointer">
                                        {{ __('pages/admin/categories.create_first') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $items->links() }}
            </div>
        @endif
    </div>

    {{-- Modal (Create/Edit) --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4"
             wire:click.self="$set('showModal', false)">
            <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-3xl overflow-hidden max-h-[90vh] flex flex-col">

                {{-- Header --}}
                <div class="flex justify-between items-center px-6 py-4 bg-slate-50 border-b border-slate-200">
                    <h3 class="text-base font-bold text-slate-800">
                        {{ $editingId ? __('pages/admin/categories.modal_edit_title', ['title' => $pageTitle]) : __('pages/admin/categories.modal_create_title', ['title' => $pageTitle]) }}
                    </h3>
                    <button wire:click="$set('showModal', false)"
                            type="button"
                            class="text-slate-400 hover:text-red-600 text-xl leading-none cursor-pointer">
                        &times;
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-6 overflow-y-auto flex-1">

                    {{-- Basic Info --}}
                    <div class="bg-white rounded-xl p-4 border border-slate-200 mb-4 space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            {{-- Section Select --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    {{ __('pages/admin/categories.section') }} <span class="text-red-500">*</span>
                                </label>
                                <select wire:model="section"
                                        class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 bg-white @error('section') border-red-500 bg-red-50/50 @enderror">
                                    <option value="">{{ __('pages/admin/categories.choose_section_placeholder') }}</option>
                                    @foreach($this->sections as $secKey => $secLabel)
                                        <option value="{{ $secKey }}">{{ $secLabel }}</option>
                                    @endforeach
                                </select>
                                @error('section') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            </div>

                            {{-- System Label --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    {{ __('pages/admin/categories.system_label_slug') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" wire:model="label"
                                       class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 @error('label') border-red-500 bg-red-50/50 @enderror"
                                       placeholder="{{ __('pages/admin/categories.label_placeholder') }}" autocomplete="off">
                                @error('label') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 items-center pt-1">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/categories.sort_order') }}</label>
                                <input type="number" wire:model="sort_order" min="0"
                                       class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500">
                                @error('sort_order') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="pt-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" wire:model="is_active"
                                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                    <span class="text-sm font-medium text-slate-700">{{ __('pages/admin/categories.active_visible_to_visitors') }}</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Featured Image --}}
                    <div class="bg-white rounded-xl p-4 border border-slate-200 mb-4">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                            {{ __('pages/admin/categories.featured_image') }}
                            @if(!$editingId)
                                <span class="text-red-500">*</span>
                            @else
                                <span class="text-slate-400 text-xs font-normal">({{ __('pages/admin/categories.optional') }})</span>
                            @endif
                        </label>

                        @if($currentImageUrl && !$removeCurrentImage)
                            <div class="flex items-center gap-3 mb-3 p-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                <img src="{{ $currentImageUrl }}" class="w-16 h-16 object-cover rounded-lg border border-slate-200" alt="{{ __('pages/admin/categories.current_image') }}">
                                <div class="flex-1">
                                    <p class="text-xs font-semibold text-slate-700">{{ __('pages/admin/categories.current_image') }}</p>
                                    <p class="text-[11px] text-slate-400">{{ __('pages/admin/categories.replace_image_hint') }}</p>
                                </div>
                                <button type="button" wire:click="$set('removeCurrentImage', true)"
                                        class="text-rose-500 hover:text-rose-700 text-xs font-semibold cursor-pointer">
                                    {{ __('pages/admin/categories.remove') }}
                                </button>
                            </div>
                        @endif

                        @if($featured_img)
                            <div class="mb-3 flex items-center gap-3 p-2.5 bg-emerald-50 rounded-xl border border-emerald-200">
                                <img src="{{ $featured_img->temporaryUrl() }}" class="w-16 h-16 object-cover rounded-lg border border-emerald-200" alt="{{ __('pages/admin/categories.new_image_preview') }}">
                                <div class="flex-1">
                                    <p class="text-xs font-semibold text-emerald-700">{{ __('pages/admin/categories.new_image_preview') }}</p>
                                    <p class="text-[11px] text-emerald-500">{{ $featured_img->getClientOriginalName() }}</p>
                                </div>
                                <button type="button" wire:click="$set('featured_img', null)"
                                        class="text-rose-500 hover:text-rose-700 text-xs font-semibold cursor-pointer">
                                    {{ __('pages/admin/categories.cancel') }}
                                </button>
                            </div>
                        @endif

                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:border-indigo-500 transition cursor-pointer bg-slate-50">
                            <input type="file" wire:model="featured_img" class="hidden" id="cat-featured-img-{{ $editingId ?? 'new' }}" accept="image/*">
                            <label for="cat-featured-img-{{ $editingId ?? 'new' }}" class="cursor-pointer">
                                <svg class="w-7 h-7 mx-auto text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-slate-600 text-xs font-medium">{{ __('pages/admin/categories.click_to_upload') }}</p>
                                <p class="text-slate-400 text-[11px] mt-0.5">{{ __('pages/admin/categories.upload_formats_hint') }}</p>
                            </label>
                        </div>

                        <div wire:loading wire:target="featured_img" class="mt-2 text-xs text-indigo-600 text-center">
                            &#8987; {{ __('pages/admin/categories.uploading') }}
                        </div>

                        @error('featured_img') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Translations --}}
                    @foreach($supportedLocales as $code => $props)
                        <div class="bg-white rounded-xl p-4 border border-slate-200 mb-3">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                                    </svg>
                                    <h4 class="text-xs font-semibold text-slate-700">
                                        {{ $props['native'] }} ({{ strtoupper($code) }})
                                    </h4>
                                </div>
                                @if($code === config('app.locale') || $code === 'en')
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-[10px] font-medium">{{ __('pages/admin/categories.required') }}</span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-[10px] font-medium">{{ __('pages/admin/categories.optional_badge') }}</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/categories.name') }}</label>
                                    <input type="text" wire:model="translations.{{ $code }}.name"
                                           dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 @error("translations.{$code}.name") border-red-500 bg-red-50/50 @enderror">
                                    @error("translations.{$code}.name") <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/categories.slug_optional') }}</label>
                                    <input type="text" wire:model="translations.{{ $code }}.slug"
                                           dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="{{ __('pages/admin/categories.auto_generated_placeholder') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/categories.description') }}</label>
                                <textarea wire:model="translations.{{ $code }}.description" rows="2"
                                          dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                          class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 resize-y min-h-[70px]"></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/categories.meta_title') }}</label>
                                    <input type="text" wire:model="translations.{{ $code }}.meta_title"
                                           dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/categories.meta_description') }}</label>
                                    <textarea wire:model="translations.{{ $code }}.meta_description" rows="2"
                                              dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                              class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 resize-y"></textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 px-6 py-4 border-t border-slate-200 bg-slate-50">
                    <button wire:click="$set('showModal', false)"
                            type="button"
                            class="px-4 py-2 bg-white text-slate-700 border border-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 cursor-pointer">
                        {{ __('pages/admin/categories.cancel') }}
                    </button>
                    <button wire:click="save"
                            type="button"
                            class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium shadow-sm cursor-pointer">
                        {{ $editingId ? __('pages/admin/categories.update') : __('pages/admin/categories.create') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>