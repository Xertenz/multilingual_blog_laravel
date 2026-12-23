@push('styles')
    <style>
        .case-modal-scroll {
            scrollbar-width: thin;
            scrollbar-color: #1e293b #0f1526;
        }
        .case-modal-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .case-modal-scroll::-webkit-scrollbar-track {
            background: #0f1526;
            border-radius: 9999px;
            margin: 6px 0;
        }
        .case-modal-scroll::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 9999px;
        }
        .case-modal-scroll::-webkit-scrollbar-thumb:hover {
            background: #dc2626;
        }
    </style>
@endpush

@php
    $isBanned = auth()->check() && method_exists(auth()->user(), 'isBanned') && auth()->user()->isBanned();
    $activePenalty = $isBanned ? auth()->user()->activePenalty : null;
@endphp

<div class="container mx-auto px-4 py-8">
    <!-- رأس لوحة المحققين -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 mb-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ __('pages/community/board.heading') }}
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ __('pages/community/board.subtitle') }}
            </p>
        </div>

        <div class="shrink-0 self-start sm:self-center flex items-center gap-2">
            @auth
                @if($isBanned)
                    <div class="bg-rose-950/80 border border-rose-800 text-rose-300 px-3 py-1.5 rounded-lg text-[11px] flex items-center gap-2">
                        <span>⚠️ {{ __('pages/community/board.account_restricted', ['reason' => $activePenalty?->reason ?? '']) }}</span>
                    </div>
                @else
                    <button @click="$dispatch('open-case-modal')"
                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs font-semibold transition shadow-lg shadow-red-600/20 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                        </svg>
                        <span>{{ __('pages/community/board.add_new_case') }}</span>
                    </button>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="text-xs text-gray-300 hover:text-white bg-slate-800 px-3 py-2 rounded-lg border border-slate-700 transition">
                    {{ __('pages/community/board.login_to_participate') }}
                </a>
            @endauth
        </div>
    </div>

    <!-- رسائل التنبيه -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-950/80 border border-emerald-800 text-emerald-400 rounded-xl text-sm">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-rose-950/80 border border-rose-800 text-rose-300 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- شريط الفلترة: الفئات + اللغة -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 pb-4 mb-6">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <button wire:click="$set('selectedCategory', '')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition whitespace-nowrap {{ $selectedCategory === '' ? 'bg-red-600 text-white' : 'bg-slate-800 text-gray-400 hover:text-white' }}">
                {{ __('pages/community/board.all') }}
            </button>
            @foreach($categories as $cat)
                @php
                    $trans = $cat->translations->where('locale', App::getLocale())->first()
                          ?? $cat->translations->first();
                @endphp
                @if($trans)
                    <button wire:click="$set('selectedCategory', '{{ $cat->id }}')"
                            class="px-4 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ $selectedCategory == $cat->id ? 'bg-red-600 text-white' : 'bg-slate-800 text-gray-400 hover:text-white' }}">
                        {{ $trans->name }}
                    </button>
                @endif
            @endforeach
        </div>

        <div class="flex items-center gap-2 shrink-0"
            x-data="{
                open: false,
                selected: @entangle('selectedLocale').live,
                labels: @js(['all' => __('pages/community/board.all_languages')] + collect($locales)->mapWithKeys(fn($props, $code) => [$code => $props['native'] . ' (' . strtoupper($code) . ')'])->all())
            }"
            @click.outside="open = false">
            <span class="text-xs text-gray-400 font-medium whitespace-nowrap">{{ __('pages/community/board.language') }}:</span>

            <div class="relative">
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open"
                        class="flex items-center gap-2 bg-slate-900 border border-slate-800 hover:border-red-600/50 text-gray-300 hover:text-white text-xs font-medium rounded-lg px-3 py-1.5 transition cursor-pointer min-w-[140px] justify-between">
                    <span class="flex items-center gap-1.5 truncate">
                        <svg class="w-3.5 h-3.5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                        </svg>
                        <span x-text="labels[selected] ?? labels['all']" class="truncate"></span>
                    </span>
                    <svg class="w-3 h-3 text-gray-500 transition-transform duration-200 shrink-0"
                        :class="open ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div x-show="open"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                    class="absolute right-0 rtl:left-0 rtl:right-auto top-full mt-2 w-48 bg-[#0f1526] border border-slate-800 rounded-xl shadow-2xl shadow-black/90 py-1.5 z-50"
                    x-cloak>
                    <button type="button"
                            @click="selected = 'all'; open = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-xs transition text-left rtl:text-right cursor-pointer"
                            :class="selected === 'all' ? 'bg-red-600/15 text-red-400 font-bold' : 'text-gray-300 hover:bg-slate-800/80 hover:text-white'">
                        <span>{{ __('pages/community/board.all_languages') }}</span>
                        <span class="text-[10px] uppercase" :class="selected === 'all' ? 'text-red-400' : 'text-slate-500'">ALL</span>
                    </button>

                    @foreach($locales as $code => $properties)
                        <button type="button"
                                @click="selected = '{{ $code }}'; open = false"
                                class="w-full flex items-center justify-between px-3 py-2 text-xs transition text-left rtl:text-right cursor-pointer"
                                :class="selected === '{{ $code }}' ? 'bg-red-600/15 text-red-400 font-bold' : 'text-gray-300 hover:bg-slate-800/80 hover:text-white'">
                            <span>{{ $properties['native'] }}</span>
                            <span class="text-[10px] uppercase" :class="selected === '{{ $code }}' ? 'text-red-400' : 'text-slate-500'">
                                {{ $code }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- شبكة عرض القضايا -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($cases as $case)
            @php
                $caseCatTrans = $case->category?->translations->where('locale', app()->getLocale())->first()
                            ?? $case->category?->translations->first();
                $caseLocaleCode = strtoupper($case->locale ?? app()->getLocale());
                $caseStatusEnum = $case->case_status instanceof \App\Enums\CommunityCaseStatus
                    ? $case->case_status
                    : \App\Enums\CommunityCaseStatus::tryFrom((string) $case->case_status);
            @endphp

            <div wire:key="board-case-{{ $case->id }}" class="bg-[#0f1526] border border-slate-800 hover:border-slate-700 rounded-xl p-5 flex flex-col justify-between transition-all duration-300 shadow-lg">
                <div>
                    <!-- الفئة والحالة واللغة والوقت -->
                    <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-[10px] font-semibold px-2.5 py-1 rounded-md bg-slate-900 text-red-400 border border-slate-800">
                                {{ $caseCatTrans->name ?? __('pages/community/board.general') }}
                            </span>
                            @if($caseStatusEnum)
                                <span class="text-[10px] font-semibold px-2 py-1 rounded-md border {{ $caseStatusEnum->badgeClass() }}">
                                    {{ $caseStatusEnum->label() }}
                                </span>
                            @endif
                            <span class="text-[10px] font-bold px-2 py-1 rounded-md bg-slate-900/90 text-slate-300 border border-slate-800">
                                {{ $caseLocaleCode }}
                            </span>
                        </div>

                        <span class="text-[10px] text-gray-500">
                            {{ $case->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <!-- العنوان -->
                    <h3 class="text-base font-bold text-gray-100 mb-2 line-clamp-2">
                        <a href="{{ route('community.cases.show', ['id' => $case->id, 'slug' => $case->slug]) }}" class="hover:text-red-500 transition-colors">
                            {{ $case->title }}
                        </a>
                    </h3>

                    <!-- مقتطف المحتوى -->
                    <p class="text-gray-400 text-xs line-clamp-3 mb-4 leading-relaxed">
                        {{ Str::limit(strip_tags($case->body), 120) }}
                    </p>
                </div>

                <!-- الشريط السفلي: الكاتب والإحصائيات + أزرار التحكم -->
                <div class="pt-3 border-t border-slate-800 space-y-2.5 text-[11px] text-slate-400">
                    <div class="flex items-center justify-between gap-2">
                        @if($case->author)
                            <a href="{{ route('authors.show', $case->author->id) }}"
                            class="truncate max-w-[140px] hover:text-white transition-colors">
                                ✍️ {{ $case->author->name }}
                            </a>
                        @else
                            <span class="truncate max-w-[140px]">
                                ✍️ {{ __('pages/community/board.anonymous_detective') }}
                            </span>
                        @endif

                        @php
                            $score = $case->score;
                            $userVote = $case->user_vote;
                        @endphp

                        <div class="flex items-center gap-1 bg-slate-900 border border-slate-800 rounded-md px-1.5 py-0.5">
                            <button type="button"
                                    @if($isBanned) disabled @else wire:click="vote({{ $case->id }}, 1)" @endif
                                    class="px-1 rounded transition {{ $isBanned ? 'opacity-40 cursor-not-allowed text-gray-500' : ($userVote === 1 ? 'text-emerald-400 font-bold' : 'text-gray-400 hover:text-emerald-400') }}"
                                    title="{{ __('pages/community/board.upvote') }}">
                                ▲
                            </button>

                            <span class="{{ $score > 0 ? 'text-emerald-400 font-bold' : ($score < 0 ? 'text-rose-400 font-bold' : 'text-gray-300') }}">
                                {{ $score }}
                            </span>

                            <button type="button"
                                    @if($isBanned) disabled @else wire:click="vote({{ $case->id }}, -1)" @endif
                                    class="px-1 rounded transition {{ $isBanned ? 'opacity-40 cursor-not-allowed text-gray-500' : ($userVote === -1 ? 'text-rose-400 font-bold' : 'text-gray-400 hover:text-rose-400') }}"
                                    title="{{ __('pages/community/board.downvote') }}">
                                ▼
                            </button>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0">
                            @if($case->relationLoaded('locations'))
                                <span>📍 {{ $case->locations->count() }}</span>
                            @endif
                            <span>💬 {{ $case->comments_count }}</span>
                            <span>👁️ {{ $case->views_count }}</span>
                        </div>
                    </div>

                    @auth
                        @php
                            $canManageCase = ! $isBanned
                                && ($case->user_id === auth()->id() || auth()->user()->hasAnyRole(['super-admin', 'editor']));
                        @endphp

                        <div class="flex items-center justify-end gap-2 pt-1">
                            @if($canManageCase)
                                <button wire:click="openEditModal({{ $case->id }})"
                                        class="px-2.5 py-1 rounded-lg bg-blue-600/20 text-blue-400 hover:bg-blue-600/30 border border-blue-600/30 font-semibold transition">
                                    ✏️ {{ __('pages/community/board.edit') }}
                                </button>

                                <button wire:click="deleteCase({{ $case->id }})"
                                        wire:confirm="{{ __('pages/community/board.confirm_delete') }}"
                                        class="px-2.5 py-1 rounded-lg bg-rose-600/20 text-rose-400 hover:bg-rose-600/30 border border-rose-600/30 font-semibold transition">
                                    🗑️ {{ __('pages/community/board.delete') }}
                                </button>
                            @endif

                            @if($case->user_id !== auth()->id())
                                <button onclick="openReportModal('{{ App\Models\CommunityCase::class }}', {{ $case->id }})"
                                        class="px-2.5 py-1 rounded-lg bg-amber-600/15 text-amber-300 hover:bg-amber-600/25 border border-amber-600/30 font-semibold transition">
                                    🚨 {{ __('pages/community/board.report') }}
                                </button>
                            @endif
                        </div>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-[#0f1526] border border-slate-800 rounded-xl space-y-3">
                <p class="text-sm text-gray-400">{{ __('pages/community/board.empty_state') }}</p>
            </div>
        @endforelse
    </div>

    <!-- التصفح -->
    <div class="mt-8">
        {{ $cases->links() }}
    </div>

    <!-- Modal إنشاء قضية جديدة -->
    @unless($isBanned)
        <div id="new-case-modal"
                x-data="{ open: false }"
                @open-case-modal.window="open = true"
                @close-case-modal.window="open = false"
                x-show="open"
                style="display: none;"
                class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">

                <div class="bg-[#0f1526] border border-slate-800 w-full max-w-2xl max-h-[90vh] rounded-2xl shadow-2xl relative flex flex-col overflow-hidden" @click.away="open = false">
                    <div class="case-modal-scroll min-h-0 flex-1 overflow-y-auto p-6">

                    <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-800">
                        <h3 class="text-base font-bold text-white">{{ __('pages/community/board.create_modal_title') }}</h3>
                        <button @click="open = false" class="text-gray-400 hover:text-white">&times;</button>
                    </div>

                    @auth
                        <form wire:submit.prevent="storeCase" class="space-y-4">

                            {{-- 1. الفئة --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_category') }}</label>
                                <select wire:model.defer="category_id"
                                        class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                    <option value="">{{ __('pages/community/board.choose_category') }}</option>
                                    @foreach($categories as $cat)
                                        @php $t = $cat->translations->first(); @endphp
                                        @if($t)
                                            <option value="{{ $cat->id }}">{{ $t->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('category_id') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 2. حالة القضية --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_status') }}</label>
                                <select wire:model.defer="case_status" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                    @foreach(\App\Enums\CommunityCaseStatus::cases() as $status)
                                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                    @endforeach
                                </select>
                                @error('case_status') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 3. العنوان --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_title') }}</label>
                                <input type="text" wire:model.defer="title" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                @error('title') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 4. الوصف --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_body') }}</label>
                                <textarea wire:model.defer="body" rows="5" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600" placeholder="{{ __('pages/community/board.placeholder_body') }}"></textarea>
                                @error('body') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 5. المواقع الجغرافية (اختياري - متعدد) --}}
                            <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-red-400">📍 {{ __('pages/community/board.locations_section') }}</span>
                                    <button type="button" wire:click="addLocation"
                                            class="text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-gray-200 px-3 py-1 rounded-lg border border-slate-700 transition">
                                        + {{ __('pages/community/board.add_location') }}
                                    </button>
                                </div>

                                @foreach($locations as $index => $loc)
                                    <div wire:key="new-loc-{{ $index }}" class="bg-slate-950/70 border border-slate-800/90 rounded-xl p-3.5 space-y-2.5">
                                        <div class="flex items-center justify-between text-xs text-gray-400">
                                            <span class="font-semibold">{{ __('pages/community/board.location_item', ['num' => $index + 1]) }}</span>
                                            <button type="button" wire:click="removeLocation({{ $index }})"
                                                    class="text-rose-400 hover:text-rose-300 text-xs">
                                                {{ __('pages/community/board.remove_location') }}
                                            </button>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_location_title') }}</label>
                                            <input type="text" wire:model.defer="locations.{{ $index }}.title"
                                                placeholder="{{ __('pages/community/board.placeholder_location_title') }}"
                                                class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                            @error("locations.$index.title") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_latitude') }}</label>
                                                <input type="text" wire:model.defer="locations.{{ $index }}.latitude"
                                                    placeholder="30.5085"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                                @error("locations.$index.latitude") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                            </div>

                                            <div>
                                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_longitude') }}</label>
                                                <input type="text" wire:model.defer="locations.{{ $index }}.longitude"
                                                    placeholder="47.7835"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                                @error("locations.$index.longitude") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_location_notes') }}</label>
                                            <textarea wire:model.defer="locations.{{ $index }}.description" rows="2"
                                                    placeholder="{{ __('pages/community/board.placeholder_location_notes') }}"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600"></textarea>
                                            @error("locations.$index.description") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                                <button type="button" @click="open = false" class="px-4 py-2 bg-slate-800 text-gray-300 rounded-lg text-sm font-semibold hover:bg-slate-700 transition">{{ __('pages/community/board.cancel') }}</button>
                                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition shadow-lg shadow-red-600/20">{{ __('pages/community/board.submit_for_review') }}</button>
                            </div>
                        </form>
                    @endauth

                </div>
            </div>
        </div>
    @endunless

    <!-- Modal تعديل القضية -->
    @auth
        @unless($isBanned)
            <div id="edit-case-modal"
                x-data="{ open: false }"
                @open-edit-case-modal.window="open = true"
                @close-edit-case-modal.window="open = false"
                x-show="open"
                style="display: none;"
                class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">

                <div class="bg-[#0f1526] border border-slate-800 w-full max-w-2xl max-h-[90vh] rounded-2xl shadow-2xl relative flex flex-col overflow-hidden" @click.away="open = false">
                    <div class="case-modal-scroll min-h-0 flex-1 overflow-y-auto p-6">
                        <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-800">
                            <h3 class="text-base font-bold text-white">{{ __('pages/community/board.edit_modal_title') }}</h3>
                            <button @click="open = false" class="text-gray-400 hover:text-white">&times;</button>
                        </div>

                        <form wire:submit.prevent="updateCase" class="space-y-4">

                            {{-- 1. الفئة --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_category') }}</label>
                                <select wire:model.defer="edit_category_id"
                                        class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                    <option value="">{{ __('pages/community/board.choose_category') }}</option>
                                    @foreach($categories as $cat)
                                        @php $t = $cat->translations->first(); @endphp
                                        @if($t)
                                            <option value="{{ $cat->id }}">{{ $t->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('edit_category_id') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 2. حالة القضية --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_status') }}</label>
                                <select wire:model.defer="edit_case_status" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                    @foreach(\App\Enums\CommunityCaseStatus::cases() as $status)
                                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                    @endforeach
                                </select>
                                @error('edit_case_status') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 3. العنوان --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_title') }}</label>
                                <input type="text" wire:model.defer="edit_title"
                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                @error('edit_title') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 4. الوصف --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_body') }}</label>
                                <textarea wire:model.defer="edit_body" rows="5"
                                        class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-red-600"></textarea>
                                @error('edit_body') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            {{-- 5. المواقع الجغرافية (اختياري - متعدد) --}}
                            <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-blue-400">📍 {{ __('pages/community/board.locations_section') }}</span>
                                    <button type="button" wire:click="addEditLocation"
                                            class="text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-gray-200 px-3 py-1 rounded-lg border border-slate-700 transition">
                                        + {{ __('pages/community/board.add_location') }}
                                    </button>
                                </div>

                                @foreach($edit_locations as $index => $loc)
                                    <div wire:key="edit-loc-{{ $index }}" class="bg-slate-950/70 border border-slate-800/90 rounded-xl p-3.5 space-y-2.5">
                                        <div class="flex items-center justify-between text-xs text-gray-400">
                                            <span class="font-semibold">{{ __('pages/community/board.location_item', ['num' => $index + 1]) }}</span>
                                            <button type="button" wire:click="removeEditLocation({{ $index }})"
                                                    class="text-rose-400 hover:text-rose-300 text-xs">
                                                {{ __('pages/community/board.remove_location') }}
                                            </button>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_location_title') }}</label>
                                            <input type="text" wire:model.defer="edit_locations.{{ $index }}.title"
                                                class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                            @error("edit_locations.$index.title") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_latitude') }}</label>
                                                <input type="text" wire:model.defer="edit_locations.{{ $index }}.latitude"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                                @error("edit_locations.$index.latitude") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                            </div>

                                            <div>
                                                <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_longitude') }}</label>
                                                <input type="text" wire:model.defer="edit_locations.{{ $index }}.longitude"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600">
                                                @error("edit_locations.$index.longitude") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/community/board.field_location_notes') }}</label>
                                            <textarea wire:model.defer="edit_locations.{{ $index }}.description" rows="2"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-sm focus:outline-none focus:border-red-600"></textarea>
                                            @error("edit_locations.$index.description") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if(!auth()->user()?->hasAnyRole(['super-admin', 'editor']))
                                <div class="bg-amber-950/40 border border-amber-800/50 rounded-xl p-3 text-xs text-amber-300">
                                    ⚠️ {{ __('pages/community/board.edit_pending_notice') }}
                                </div>
                            @endif

                            <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                                <button type="button" @click="open = false"
                                        class="px-4 py-2 bg-slate-800 text-gray-300 rounded-lg text-sm font-semibold hover:bg-slate-700 transition">
                                    {{ __('pages/community/board.cancel') }}
                                </button>
                                <button type="submit"
                                        class="px-6 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-600/20">
                                    {{ __('pages/community/board.update_case') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endunless
    @endauth
</div>