@extends('layouts.admin.master')
@section('title', __('pages/admin/timelines.page_title'))

@section('content')
<div class="container mx-auto pb-8 px-4">

    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800">{{ __('pages/admin/timelines.page_heading') }}</h1>
        <p class="text-xs text-slate-500">{{ __('pages/admin/timelines.page_subtitle') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Articles List -->
        <div class="lg:col-span-4 bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <h2 class="text-sm font-bold text-slate-700 mb-3 border-b border-slate-100 pb-2">{{ __('pages/admin/timelines.select_article_heading') }}</h2>

            <div class="space-y-2 max-h-[600px] overflow-y-auto pe-1">
                @foreach($articles as $art)
                    @php
                        $artTitle = $art->translations->firstWhere('locale', app()->getLocale())->title
                            ?? $art->translations->first()->title
                            ?? $art->label;
                        $eventCount = $art->timelines->count();
                        $eventCountText = $eventCount === 1
                            ? __('pages/admin/timelines.event_count_one', ['count' => $eventCount])
                            : __('pages/admin/timelines.event_count_other', ['count' => $eventCount]);
                        $catLabel = $art->category->label ?? __('pages/admin/timelines.uncategorized');
                    @endphp
                    <a href="{{ route('admin.timelines.index', ['article_id' => $art->id]) }}"
                       class="block p-3 rounded-xl border transition-all {{ optional($selectedArticle)->id === $art->id ? 'bg-indigo-50 border-indigo-300 ring-1 ring-indigo-300' : 'bg-slate-50 border-slate-200 hover:bg-slate-100' }}">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="text-xs font-semibold text-slate-800 truncate">{{ $artTitle }}</span>
                            <span class="bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-md shrink-0">
                                {{ $eventCountText }}
                            </span>
                        </div>
                        <span class="text-[11px] text-slate-500 block truncate">{{ $art->label }} &bull; {{ $catLabel }}</span>
                    </a>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $articles->links() }}
            </div>
        </div>

        <!-- Right Column: Selected Article Timeline & Add Event Form -->
        <div class="lg:col-span-8 space-y-6">
            @if($selectedArticle)

                <!-- Existing Timeline Events -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-800">
                            {{ __('pages/admin/timelines.timeline_for_article_heading') }} <span class="text-indigo-600">{{ $selectedArticle->label }}</span>
                        </h2>
                        <p class="text-xs text-slate-500">{{ __('pages/admin/timelines.timeline_manage_hint') }}</p>
                    </div>

                    @if($selectedArticle->timelines->count() > 0)
                        <div class="space-y-3" x-data="{ editingTimeline: null }">
                            @foreach($selectedArticle->timelines as $item)
                                @php
                                    $existingTrans = $item->translations->keyBy('locale');
                                    $currentTrans = $item->getLocalizedTranslation();
                                @endphp
                                <div class="bg-slate-50 border border-slate-200 p-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 text-[10px]">
                                                #{{ $item->sort_order }}
                                            </span>
                                            @if($item->displayTime())
                                                <span class="px-2 py-0.5 rounded bg-indigo-100 text-indigo-700 font-semibold text-[11px]">
                                                    🕒 {{ $item->displayTime() }}
                                                </span>
                                            @endif
                                            <span class="font-bold text-slate-800 text-sm">
                                                {{ $currentTrans->title ?? __('pages/admin/timelines.untitled_event') }}
                                            </span>
                                        </div>
                                        @if(!empty($currentTrans?->description))
                                            <p class="text-slate-600 text-xs leading-relaxed">{{ $currentTrans->description }}</p>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button"
                                                @click="editingTimeline = {{ $item->id }}"
                                                class="bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-2.5 py-1 rounded text-xs font-semibold cursor-pointer">
                                            {{ __('pages/admin/timelines.edit_or_locales') }}
                                        </button>

                                        <form action="{{ route('admin.timelines.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('{{ __('pages/admin/timelines.confirm_delete_event') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold px-2 py-1 cursor-pointer">
                                                {{ __('pages/admin/timelines.delete') }}
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Edit Timeline Event Modal -->
                                    <div x-show="editingTimeline === {{ $item->id }}"
                                        x-cloak
                                        @click.self="editingTimeline = null"
                                        class="fixed inset-0 z-[99999] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 !m-0">
                                        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-3xl overflow-hidden h-[90vh] max-h-[90vh] flex flex-col">

                                            {{-- Modal Header --}}
                                            <div class="flex justify-between items-center px-6 py-4 bg-slate-50 border-b border-slate-200 shrink-0">
                                                <h4 class="text-base font-bold text-slate-800">
                                                    {{ __('pages/admin/timelines.edit_event_modal_title', ['id' => $item->id]) }}
                                                </h4>
                                                <button type="button"
                                                        @click="editingTimeline = null"
                                                        class="text-slate-400 hover:text-red-600 text-xl leading-none cursor-pointer">
                                                    &times;
                                                </button>
                                            </div>

                                            <form action="{{ route('admin.timelines.update', $item->id) }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                                                @csrf
                                                @method('PUT')

                                                {{-- Modal Body --}}
                                                <div class="p-6 overflow-y-auto flex-1 min-h-0 space-y-4">
                                                    {{-- Basic Date & Order Card --}}
                                                    <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-3">
                                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                            <div>
                                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                                    {{ __('pages/admin/timelines.full_event_date') }}
                                                                </label>
                                                                <input type="date"
                                                                    name="event_date"
                                                                    value="{{ optional($item->event_date)->translatedFormat('Y-m-d') }}"
                                                                    class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500">
                                                            </div>
                                                            <div>
                                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                                    {{ __('pages/admin/timelines.sort_order') }}
                                                                </label>
                                                                <input type="number"
                                                                    name="sort_order"
                                                                    min="0"
                                                                    value="{{ $item->sort_order }}"
                                                                    class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500">
                                                            </div>
                                                            <div>
                                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                                    {{ __('pages/admin/timelines.year_only') }}
                                                                </label>
                                                                <input type="number"
                                                                    name="event_year"
                                                                    min="1"
                                                                    max="9999"
                                                                    value="{{ $item->event_year }}"
                                                                    placeholder="{{ __('pages/admin/timelines.year_placeholder') }}"
                                                                    class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500">
                                                            </div>
                                                            <div>
                                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                                    {{ __('pages/admin/timelines.month_with_year') }}
                                                                </label>
                                                                <select name="event_month"
                                                                        class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                                                                    <option value="">{{ __('pages/admin/timelines.none_option') }}</option>
                                                                    @for($m = 1; $m <= 12; $m++)
                                                                        <option value="{{ $m }}" {{ (int) $item->event_month === $m ? 'selected' : '' }}>
                                                                            {{ str_pad((string) $m, 2, '0', STR_PAD_LEFT) }} - {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                                                        </option>
                                                                    @endfor
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Translations Cards --}}
                                                    <div class="space-y-3">
                                                        <span class="text-xs font-bold text-slate-700 block">
                                                            {{ __('pages/admin/timelines.event_details_by_locale') }}
                                                        </span>

                                                        @foreach($locales as $code => $name)
                                                            <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-3">
                                                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                                                    <div class="flex items-center gap-2">
                                                                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                                                                        </svg>
                                                                        <h5 class="text-xs font-semibold text-slate-700">
                                                                            {{ $name }} ({{ strtoupper($code) }})
                                                                        </h5>
                                                                    </div>
                                                                    <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-[10px] font-medium">
                                                                        {{ __('pages/admin/timelines.optional_badge') }}
                                                                    </span>
                                                                </div>

                                                                <div>
                                                                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                                        {{ __('pages/admin/timelines.time_label_period') }}
                                                                    </label>
                                                                    <input type="text"
                                                                        name="translations[{{ $code }}][time_label]"
                                                                        value="{{ $existingTrans[$code]->time_label ?? '' }}"
                                                                        placeholder="{{ __('pages/admin/timelines.time_label_edit_placeholder') }}"
                                                                        class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500">
                                                                </div>

                                                                <div>
                                                                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                                        {{ __('pages/admin/timelines.event_title_label') }}
                                                                    </label>
                                                                    <input type="text"
                                                                        name="translations[{{ $code }}][title]"
                                                                        value="{{ $existingTrans[$code]->title ?? '' }}"
                                                                        placeholder="{{ __('pages/admin/timelines.event_title_edit_placeholder') }}"
                                                                        class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500">
                                                                </div>

                                                                <div>
                                                                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                                        {{ __('pages/admin/timelines.event_description_label') }}
                                                                    </label>
                                                                    <textarea name="translations[{{ $code }}][description]"
                                                                            rows="2"
                                                                            placeholder="{{ __('pages/admin/timelines.event_description_edit_placeholder') }}"
                                                                            class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 outline-none transition focus:border-indigo-500 focus:ring-indigo-500 resize-y min-h-[70px]">{{ $existingTrans[$code]->description ?? '' }}</textarea>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                {{-- Modal Footer --}}
                                                <div class="flex justify-end gap-3 px-6 py-4 border-t border-slate-200 bg-slate-50 shrink-0">
                                                    <button type="button"
                                                            @click="editingTimeline = null"
                                                            class="px-4 py-2 bg-white text-slate-700 border border-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 transition cursor-pointer">
                                                        {{ __('pages/admin/timelines.cancel') }}
                                                    </button>
                                                    <button type="submit"
                                                            class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium shadow-sm transition cursor-pointer">
                                                        {{ __('pages/admin/timelines.save_changes') }}
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 py-4">{{ __('pages/admin/timelines.no_events_recorded') }}</p>
                    @endif
                </div>

                <!-- Add New Timeline Event -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">{{ __('pages/admin/timelines.add_new_event_heading') }}</h3>

                    <form action="{{ route('admin.timelines.store', $selectedArticle->id) }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-indigo-50/50 p-3 rounded-xl border border-indigo-100">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/timelines.full_event_date') }}</label>
                                <input type="date" name="event_date" value="{{ old('event_date') }}"
                                       class="w-full bg-white rounded-lg border border-slate-300 text-xs py-2 px-3 outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/timelines.sort_order') }}</label>
                                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', 0) }}"
                                       class="w-full bg-white rounded-lg border border-slate-300 text-xs py-2 px-3 outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/timelines.year_only') }}</label>
                                <input type="number" name="event_year" min="1" max="9999" value="{{ old('event_year') }}"
                                       placeholder="{{ __('pages/admin/timelines.year_placeholder') }}"
                                       class="w-full bg-white rounded-lg border border-slate-300 text-xs py-2 px-3 outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/timelines.month_with_year') }}</label>
                                <select name="event_month" class="w-full bg-white rounded-lg border border-slate-300 text-xs py-2 px-3 outline-none focus:border-indigo-500">
                                    <option value="">{{ __('pages/admin/timelines.none_option') }}</option>
                                    @for($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ (string) old('event_month') === (string) $m ? 'selected' : '' }}>
                                            {{ str_pad((string) $m, 2, '0', STR_PAD_LEFT) }} - {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="space-y-3 pt-2">
                            <span class="text-xs font-bold text-slate-700 block">{{ __('pages/admin/timelines.event_details_per_locale') }}</span>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($locales as $code => $name)
                                    <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-2">
                                        <div class="flex items-center justify-between gap-2 border-b border-slate-200 pb-1">
                                            <span class="text-xs font-bold text-indigo-700 uppercase">{{ $name }} ({{ $code }})</span>
                                            <span class="text-[10px] bg-slate-200 text-slate-600 font-semibold px-2 py-0.5 rounded">{{ __('pages/admin/timelines.optional_badge') }}</span>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] text-slate-500 mb-1">{{ __('pages/admin/timelines.time_label_period') }}</label>
                                            <input type="text"
                                                   name="translations[{{ $code }}][time_label]"
                                                   value="{{ old("translations.$code.time_label") }}"
                                                   class="w-full rounded-lg border border-slate-300 text-xs py-1.5 px-2.5 outline-none focus:border-indigo-500"
                                                   placeholder="{{ __('pages/admin/timelines.time_label_create_placeholder') }}">
                                        </div>

                                        <div>
                                            <label class="block text-[11px] text-slate-500 mb-1">{{ __('pages/admin/timelines.event_title_label') }}</label>
                                            <input type="text"
                                                   name="translations[{{ $code }}][title]"
                                                   value="{{ old("translations.$code.title") }}"
                                                   class="w-full rounded-lg border border-slate-300 text-xs py-1.5 px-2.5 outline-none focus:border-indigo-500"
                                                   placeholder="{{ __('pages/admin/timelines.event_title_create_placeholder') }}">
                                        </div>

                                        <div>
                                            <label class="block text-[11px] text-slate-500 mb-1">{{ __('pages/admin/timelines.event_description_label') }}</label>
                                            <textarea name="translations[{{ $code }}][description]"
                                                      rows="2"
                                                      class="w-full rounded-lg border border-slate-300 text-xs py-1.5 px-2.5 outline-none focus:border-indigo-500"
                                                      placeholder="{{ __('pages/admin/timelines.event_description_create_placeholder') }}"></textarea>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-end pt-3 border-t border-slate-100">
                            <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700 text-xs transition shadow-sm cursor-pointer">
                                {{ __('pages/admin/timelines.save_timeline_event') }}
                            </button>
                        </div>
                    </form>
                </div>

            @else
                <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-400">
                    <p class="text-sm font-semibold text-slate-600">{{ __('pages/admin/timelines.no_article_selected_message') }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.showToast === 'function') {
            @if(session('success'))
                window.showToast({
                    icon: 'success',
                    title: @json(__('pages/admin/timelines.toast_success')),
                    text: @json(session('success')),
                });
            @elseif(session('error'))
                window.showToast({
                    icon: 'error',
                    title: @json(__('pages/admin/timelines.toast_error')),
                    text: @json(session('error')),
                });
            @elseif($errors->any())
                window.showToast({
                    icon: 'error',
                    title: @json(__('pages/admin/timelines.toast_validation_error')),
                    text: @json($errors->first()),
                });
            @endif
        }
    });
</script>
@endpush