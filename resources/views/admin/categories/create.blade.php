@extends('layouts.admin.master')
@section('title', 'Create Category')

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-3xl">

    <!-- Header -->
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Create Category</h1>
            <p class="text-xs text-slate-500">Add a category and assign it to a content section.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}"
           class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs">
            &larr; Back to Categories
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            @error('translations')
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                    {{ $message }}
                </div>
            @enderror

            <!-- Section & Label -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <div>
                    <label for="section" class="block text-xs font-semibold text-slate-600 mb-1">
                        Section <span class="text-red-500">*</span>
                    </label>
                    <select name="section" id="section"
                            class="w-full rounded-lg border @error('section') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                        <option value="" disabled {{ old('section', request('section')) ? '' : 'selected' }}>-- Choose Section --</option>
                        @foreach($sections as $secKey => $secLabel)
                            <option value="{{ $secKey }}" {{ old('section', request('section')) === $secKey ? 'selected' : '' }}>
                                {{ $secLabel }} ({{ $secKey }})
                            </option>
                        @endforeach
                    </select>
                    @error('section')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="label" class="block text-xs font-semibold text-slate-600 mb-1">
                        Internal Label <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="label"
                           id="label"
                           value="{{ old('label') }}"
                           placeholder="e.g., unsolved-mysteries"
                           autocomplete="off"
                           class="w-full rounded-lg border @error('label') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                    @error('label')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-semibold text-slate-600 mb-1">Sort Order</label>
                    <input type="number"
                           name="sort_order"
                           id="sort_order"
                           min="0"
                           value="{{ old('sort_order', 0) }}"
                           class="w-full rounded-lg border @error('sort_order') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                    @error('sort_order')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-end pb-1">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', '1') ? 'checked' : '' }}
                               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Active Category</span>
                    </label>
                </div>
            </div>

            <!-- Translations -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Translations</h3>

                @foreach($locales as $localeCode => $properties)
                    <div class="p-4 bg-slate-50/60 rounded-xl border border-slate-200">
                        <label for="name_{{ $localeCode }}" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded border border-indigo-100 font-mono text-[11px] mr-1">
                                {{ strtoupper($localeCode) }}
                            </span>
                            {{ $properties['native'] ?? strtoupper($localeCode) }} Name
                        </label>
                        <input type="text"
                               name="translations[{{ $localeCode }}][name]"
                               id="name_{{ $localeCode }}"
                               value="{{ old("translations.{$localeCode}.name") }}"
                               placeholder="Category name in {{ $properties['native'] ?? strtoupper($localeCode) }}"
                               class="w-full rounded-lg border @error("translations.{$localeCode}.name") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                        @error("translations.{$localeCode}.name")
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.categories.index') }}"
                   class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 transition text-sm">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700 transition text-sm shadow-2xs cursor-pointer">
                    Save Category &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection