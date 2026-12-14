@php
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

@extends('layouts.admin.master')
@section('title', __('pages/admin/categories.edit_page_title'))

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-3xl">

    <!-- Header -->
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/categories.edit_page_title') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/categories.edit_page_subtitle', ['id' => $category->id]) }}</p>
        </div>
        <a href="{{ route('admin.categories.index', ['section' => $category->section]) }}"
           class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-2xs whitespace-nowrap">
            {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/categories.back_to_categories') }}
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            @error('translations')
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                    {{ $message }}
                </div>
            @enderror

            <!-- Section & Label -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <div>
                    <label for="section" class="block text-xs font-semibold text-slate-600 mb-1">
                        {{ __('pages/admin/categories.section') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="section" id="section"
                            class="w-full rounded-lg border @error('section') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                        @foreach($sections as $secKey => $secLabel)
                            <option value="{{ $secKey }}" {{ old('section', $category->section) === $secKey ? 'selected' : '' }}>
                                {{ __('pages/admin/categories.section_with_key', ['label' => $secLabel, 'key' => $secKey]) }}
                            </option>
                        @endforeach
                    </select>
                    @error('section')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="label" class="block text-xs font-semibold text-slate-600 mb-1">
                        {{ __('pages/admin/categories.internal_label') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="label"
                           id="label"
                           value="{{ old('label', $category->label) }}"
                           autocomplete="off"
                           class="w-full rounded-lg border @error('label') border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                    @error('label')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/categories.sort_order') }}</label>
                    <input type="number"
                           name="sort_order"
                           id="sort_order"
                           min="0"
                           value="{{ old('sort_order', $category->sort_order) }}"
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
                               {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>{{ __('pages/admin/categories.active_category') }}</span>
                    </label>
                </div>
            </div>

            <!-- Translations -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('pages/admin/categories.translations_heading') }}</h3>

                @foreach($locales as $localeCode => $properties)
                    @php
                        $existingTrans = $translations->get($localeCode);
                        $nativeLocale = $properties['native'] ?? strtoupper($localeCode);
                    @endphp
                    <div class="p-4 bg-slate-50/60 rounded-xl border border-slate-200">
                        <label for="name_{{ $localeCode }}" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded border border-indigo-100 text-[11px] me-1">
                                {{ strtoupper($localeCode) }}
                            </span>
                            {{ $nativeLocale }} — {{ __('pages/admin/categories.name') }}
                        </label>
                        <input type="text"
                               name="translations[{{ $localeCode }}][name]"
                               id="name_{{ $localeCode }}"
                               value="{{ old("translations.{$localeCode}.name", $existingTrans?->name ?? '') }}"
                               dir="{{ $localeCode === 'ar' ? 'rtl' : 'ltr' }}"
                               placeholder="{{ __('pages/admin/categories.category_name_in_locale', ['locale' => $nativeLocale]) }}"
                               class="w-full rounded-lg border @error("translations.{$localeCode}.name") border-red-500 bg-red-50/50 @else border-slate-300 @enderror focus:border-indigo-500 text-sm py-2 px-3 outline-none transition bg-white">
                        @error("translations.{$localeCode}.name")
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.categories.index', ['section' => $category->section]) }}"
                   class="bg-white text-slate-700 font-semibold px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 transition text-sm">
                    {{ __('pages/admin/categories.cancel') }}
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700 transition text-sm shadow-2xs cursor-pointer">
                    {{ __('pages/admin/categories.update_category') }} {!! $isRtl ? '&larr;' : '&rarr;' !!}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection