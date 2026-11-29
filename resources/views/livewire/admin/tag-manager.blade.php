<div>
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ $pageTitle }}</h2>
            <p class="text-sm text-slate-500">Manage, edit, and organize {{ strtolower($pageTitle) }} across all sections</p>
        </div>
        <button wire:click="openCreateModal"
                type="button"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm flex items-center gap-2 cursor-pointer">
            <span>+ Add New</span>
        </button>
    </div>

    {{-- Section Filter Tabs & Search --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            <button type="button"
                    wire:click="$set('sectionFilter', '')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition cursor-pointer {{ $sectionFilter === '' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                All Sections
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
                   placeholder="Search label or name..."
                   class="w-full rounded-lg border border-slate-300 text-xs py-2 px-3 outline-none transition focus:border-indigo-500">
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase">
                        <th class="py-3 px-4 w-16">ID</th>
                        <th class="py-3 px-4">Section</th>
                        <th class="py-3 px-4">Label</th>
                        <th class="py-3 px-4">Translations</th>
                        <th class="py-3 px-4 w-32">Status</th>
                        <th class="py-3 px-4 text-right w-44">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70 transition-colors" wire:key="tag-row-{{ $item->id }}">
                            <td class="py-3 px-4 font-mono text-xs text-slate-500">#{{ $item->id }}</td>

                            {{-- Section Badge --}}
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ $this->sections[$item->section] ?? $item->section }}
                                </span>
                            </td>

                            <td class="py-3 px-4 font-medium text-slate-800">{{ $item->label }}</td>

                            {{-- Translations --}}
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-1.5 flex-nowrap">
                                    @foreach($supportedLocales as $code => $props)
                                        @php $trans = $item->translations->firstWhere('locale', $code); @endphp
                                        @if($trans)
                                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg"
                                                  title="{{ $trans->name }}">
                                                {{ strtoupper($code) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-mono bg-red-50 text-red-400 border border-dashed border-red-200 rounded-lg"
                                                  title="{{ __('Missing translation') }}">
                                                {{ strtoupper($code) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            {{-- Status --}}
                            <td class="py-3 px-4">
                                <button wire:click="toggleActive({{ $item->id }})"
                                        type="button"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border transition-colors cursor-pointer
                                        {{ $item->is_active
                                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'
                                            : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200' }}"
                                        title="{{ $item->is_active ? 'Click to deactivate' : 'Click to activate' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>

                            {{-- Actions --}}
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="openEditModal({{ $item->id }})"
                                            type="button"
                                            class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        Edit
                                    </button>
                                    <button wire:click="delete({{ $item->id }})"
                                            wire:confirm="{{ __('Are you sure you want to delete this item?') }}"
                                            type="button"
                                            class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 text-sm">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-3xl mb-2">🏷️</span>
                                    <p class="font-medium text-slate-600">No {{ strtolower($pageTitle) }} found.</p>
                                    <button wire:click="openCreateModal" type="button"
                                            class="text-indigo-600 hover:underline text-xs font-medium mt-2 cursor-pointer">
                                        Create your first one &rarr;
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $items->links() }}
            </div>
        @endif
    </div>

    {{-- Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4"
             wire:click.self="$set('showModal', false)">
            <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-3xl overflow-hidden max-h-[90vh] flex flex-col">

                {{-- Modal Header --}}
                <div class="flex justify-between items-center px-6 py-4 bg-slate-50 border-b border-slate-200">
                    <h3 class="text-base font-bold text-slate-800">
                        {{ $editingId ? __('Edit') : __('Create') }} {{ $pageTitle }}
                    </h3>
                    <button wire:click="$set('showModal', false)"
                            type="button"
                            class="text-slate-400 hover:text-red-600 text-xl leading-none cursor-pointer">
                        &times;
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="p-6 overflow-y-auto flex-1">

                    {{-- Basic Information --}}
                    <div class="bg-white rounded-xl p-4 border border-slate-200 mb-4 space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            {{-- Section Select --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Section <span class="text-red-500">*</span>
                                </label>
                                <select wire:model="section"
                                        class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 bg-white @error('section') border-red-500 bg-red-50/50 @enderror">
                                    <option value="">-- Choose Section --</option>
                                    @foreach($this->sections as $secKey => $secLabel)
                                        <option value="{{ $secKey }}">{{ $secLabel }}</option>
                                    @endforeach
                                </select>
                                @error('section') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            </div>

                            {{-- System Label --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    System Label (Slug) <span class="text-red-500">*</span>
                                </label>
                                <input type="text" wire:model="label"
                                       class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 @error('label') border-red-500 bg-red-50/50 @enderror"
                                       placeholder="e.g., true-crime" autocomplete="off">
                                @error('label') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="is_active"
                                       class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                <span class="text-sm font-medium text-slate-700">Active (visible to visitors)</span>
                            </label>
                            <p class="text-[11px] text-slate-400 mt-1">Inactive tags won't appear in public dropdowns.</p>
                        </div>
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
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-[10px] font-medium">Required</span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-[10px] font-medium">Optional</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Name</label>
                                    <input type="text" wire:model="translations.{{ $code }}.name"
                                           dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 @error("translations.{$code}.name") border-red-500 bg-red-50/50 @enderror"
                                           placeholder="e.g., {{ $code === 'ar' ? 'جرائم حقيقية' : 'True Crime' }}">
                                    @error("translations.{$code}.name") <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Slug (Optional)</label>
                                    <input type="text" wire:model="translations.{{ $code }}.slug"
                                           dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="Auto-generated">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
                                <textarea wire:model="translations.{{ $code }}.description" rows="2"
                                          dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                          class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 resize-y min-h-[70px]"
                                          placeholder="Brief description of this tag..."></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Meta Title</label>
                                    <input type="text" wire:model="translations.{{ $code }}.meta_title"
                                           dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                           class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="SEO Title">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Meta Description</label>
                                    <textarea wire:model="translations.{{ $code }}.meta_description" rows="1"
                                              dir="{{ $code === 'ar' ? 'rtl' : 'ltr' }}"
                                              class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 resize-y min-h-[50px]"
                                              placeholder="SEO Description"></textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Modal Footer --}}
                <div class="flex justify-end gap-3 px-6 py-4 border-t border-slate-200 bg-slate-50">
                    <button wire:click="$set('showModal', false)"
                            type="button"
                            class="px-4 py-2 bg-white text-slate-700 border border-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 transition cursor-pointer">
                        {{ __('Cancel') }}
                    </button>
                    <button wire:click="save"
                            type="button"
                            class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium shadow-sm transition cursor-pointer">
                        {{ $editingId ? __('Update') : __('Create') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>