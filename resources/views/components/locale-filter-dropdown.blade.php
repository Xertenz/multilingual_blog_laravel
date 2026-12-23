@props([
    'locales' => [],
    'selected' => '',
    'name' => 'locale',
    'allLabel' => '',
    'label' => '',
])

@php
    $localeOptions = collect($locales)
        ->mapWithKeys(fn ($props, $code) => [
            $code => ($props['native'] ?? strtoupper($code)) . ' (' . strtoupper($code) . ')',
        ])
        ->all();
    $optionsMap = ['' => $allLabel] + $localeOptions;
    $currentValue = (string) ($selected ?? '');
@endphp

<div class="flex items-center gap-2 shrink-0"
     x-data="{
         open: false,
         selected: @js($currentValue),
         labels: @js($optionsMap),
     }"
     @click.outside="open = false">
    @if($label !== '')
        <span class="text-xs text-slate-400 font-medium whitespace-nowrap">{{ $label }}:</span>
    @endif

    <input type="hidden" name="{{ $name }}" :value="selected">

    <div class="relative">
        <button type="button"
                @click="open = !open"
                :aria-expanded="open"
                class="flex items-center gap-2 bg-slate-900 border border-slate-700 hover:border-red-600/50 text-slate-200 hover:text-white text-xs font-medium rounded-lg px-3 py-1.5 transition cursor-pointer min-w-[155px] justify-between">
            <span class="flex items-center gap-1.5 truncate">
                <svg class="w-3.5 h-3.5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
                <span x-text="labels[selected] ?? labels['']" class="truncate"></span>
            </span>
            <svg class="w-3 h-3 text-slate-400 transition-transform duration-200 shrink-0"
                 :class="open ? 'rotate-180' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
             class="absolute right-0 rtl:left-0 rtl:right-auto top-full mt-2 w-52 bg-[#0f1526] border border-slate-800 rounded-xl shadow-2xl shadow-black/90 py-1.5 z-50 max-h-64 overflow-y-auto"
             x-cloak>
            <button type="button"
                    @click="selected = ''; open = false"
                    class="w-full flex items-center justify-between px-3 py-2 text-xs transition text-left rtl:text-right cursor-pointer"
                    :class="selected === '' ? 'bg-red-600/15 text-red-400 font-bold' : 'text-gray-300 hover:bg-slate-800/80 hover:text-white'">
                <span class="truncate">{{ $allLabel }}</span>
                <span class="text-[10px] uppercase" :class="selected === '' ? 'text-red-400' : 'text-slate-500'">ALL</span>
            </button>

            @foreach($locales as $localeCode => $localeInfo)
                <button type="button"
                        @click="selected = '{{ $localeCode }}'; open = false"
                        class="w-full flex items-center justify-between px-3 py-2 text-xs transition text-left rtl:text-right cursor-pointer"
                        :class="selected === '{{ $localeCode }}' ? 'bg-red-600/15 text-red-400 font-bold' : 'text-gray-300 hover:bg-slate-800/80 hover:text-white'">
                    <span class="truncate">{{ $localeInfo['native'] ?? strtoupper($localeCode) }}</span>
                    <span class="text-[10px] uppercase" :class="selected === '{{ $localeCode }}' ? 'text-red-400' : 'text-slate-500'">
                        {{ $localeCode }}
                    </span>
                </button>
            @endforeach
        </div>
    </div>
</div>