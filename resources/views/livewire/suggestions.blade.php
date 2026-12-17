<div class="container mx-auto px-4 py-8">

    <!-- الهيدر الموحّد — مطابق لصفحات الكتب والألعاب والفئات -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 mb-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ __('pages/suggestions/index.heading') }}
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ __('pages/suggestions/index.subtitle') }}
            </p>
        </div>

        <!-- يمين الصندوق: عدّاد + زر الإجراء -->
        <div class="shrink-0 self-start sm:self-center flex items-center gap-2">
            <span class="inline-block px-2.5 py-1 bg-slate-900 text-gray-300 text-[11px] rounded-md border border-slate-800">
                {{ trans_choice('pages/suggestions/index.suggestions_count', $suggestions->total(), ['count' => $suggestions->total()]) }}
            </span>

            @auth
                <button type="button"
                        wire:click="openCreateModal"
                        class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs uppercase px-4 py-2 rounded-lg shadow-lg shadow-red-900/30 transition flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>{{ __('pages/suggestions/index.suggest_case') }}</span>
                </button>
            @else
                <a href="{{ route('login') }}"
                   class="bg-slate-800 hover:bg-slate-700 text-gray-300 font-bold text-xs px-4 py-2 rounded-lg border border-slate-700 transition text-center">
                    {{ __('pages/suggestions/index.login_to_suggest') }}
                </a>
            @endauth
        </div>
    </div>

    <!-- رسالة النجاح -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-950/80 border border-emerald-800 text-emerald-300 text-xs rounded-xl flex items-center justify-between">
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- شريط التصفية والفرز — متجاوب -->
    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3 mb-6">

        <!-- أزرار التصفية (الأكثر طلباً / الأحدث) -->
        <div class="flex items-center gap-2 flex-shrink-0">
            <button type="button"
                    wire:click="$set('filter', 'popular')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer {{ $filter === 'popular' ? 'bg-red-950/80 text-red-400 border border-red-800/60' : 'bg-slate-900 text-gray-400 hover:text-white border border-slate-800' }}">
                {{ __('pages/suggestions/index.most_wanted') }}
            </button>
            <button type="button"
                    wire:click="$set('filter', 'latest')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer {{ $filter === 'latest' ? 'bg-red-950/80 text-red-400 border border-red-800/60' : 'bg-slate-900 text-gray-400 hover:text-white border border-slate-800' }}">
                {{ __('pages/suggestions/index.newest') }}
            </button>
        </div>

        <!-- فلتر مقترحاتي فقط (يظهر للمسجلين فقط) -->
        @auth
        <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-gray-300 hover:text-white select-none whitespace-nowrap">
            <input type="checkbox" wire:model.live="mySuggestionsOnly" class="w-4 h-4 rounded bg-slate-900 border-slate-800 text-red-600 focus:ring-red-600/50 focus:ring-offset-0 cursor-pointer">
            <span>{{ __('pages/suggestions/index.my_suggestions_only') }}</span>
        </label>
        @endauth

        <!-- قائمة اختيار اللغة — منسقة على غرار Navbar -->
        <div class="flex items-center gap-2 flex-shrink-0"
            x-data="{
                open: false,
                selected: @entangle('selectedLocale').live,
                labels: @js(['all' => __('pages/suggestions/index.all_languages')] + collect($locales)->mapWithKeys(fn($props, $code) => [$code => $props['native'] . ' (' . strtoupper($code) . ')'])->all())
            }"
            @click.outside="open = false">
            <span class="text-xs text-gray-400 font-medium whitespace-nowrap">{{ __('pages/suggestions/index.language') }}:</span>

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
                        <span>{{ __('pages/suggestions/index.all_languages') }}</span>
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

    <!-- قائمة الاقتراحات -->
    <div class="space-y-4">
        @forelse($suggestions as $suggestion)
            @php
                $isVoted = $suggestion->isVotedBy(auth()->user());
                $canManage = auth()->check()
                    && auth()->id() === $suggestion->user_id
                    && $suggestion->status === \App\Enums\SuggestionStatus::PENDING;
            @endphp
            <div wire:key="suggestion-{{ $suggestion->id }}"
                 class="bg-[#0f1526] border border-slate-800 hover:border-slate-700 rounded-xl p-4 transition flex items-start gap-3 sm:gap-4 shadow-lg">

                <!-- زر التصويت -->
                <button type="button"
                        wire:click="toggleVote({{ $suggestion->id }})"
                        class="group flex flex-col items-center justify-center p-2 sm:p-2.5 rounded-xl border transition min-w-[46px] sm:min-w-[54px] flex-shrink-0 cursor-pointer {{ $isVoted ? 'bg-red-600/20 border-red-600/60 text-red-500' : 'bg-slate-900 border-slate-800 text-gray-400 hover:border-slate-700 hover:text-white' }}">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform group-hover:-translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path>
                    </svg>
                    <span class="text-[11px] sm:text-xs font-black mt-1">{{ $suggestion->votes_count }}</span>
                </button>

                <!-- تفاصيل الاقتراح -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <div class="flex items-center gap-2 flex-wrap min-w-0">
                            <h2 class="text-sm md:text-base font-bold text-gray-200 break-words">{{ $suggestion->title }}</h2>

                            <!-- بادج الحالة -->
                            @if($suggestion->status === \App\Enums\SuggestionStatus::PENDING)
                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-amber-950/60 text-amber-400 border border-amber-800/40 rounded-md whitespace-nowrap">{{ __('pages/suggestions/index.status_pending') }}</span>
                            @elseif($suggestion->status === \App\Enums\SuggestionStatus::APPROVED)
                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-blue-950/60 text-blue-400 border border-blue-800/40 rounded-md whitespace-nowrap">{{ __('pages/suggestions/index.status_approved') }}</span>
                            @elseif($suggestion->status === \App\Enums\SuggestionStatus::WRITTEN)
                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-emerald-950/60 text-emerald-400 border border-emerald-800/40 rounded-md whitespace-nowrap">{{ __('pages/suggestions/index.status_written') }}</span>
                            @endif
                        </div>

                        @if($canManage)
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button"
                                        wire:click="openEditModal({{ $suggestion->id }})"
                                        class="px-2.5 py-1 text-[11px] font-semibold text-slate-300 hover:text-white bg-slate-900 hover:bg-slate-800 border border-slate-700/80 rounded-lg transition cursor-pointer">
                                    {{ __('pages/suggestions/index.edit') }}
                                </button>
                                <button type="button"
                                        wire:click="deleteSuggestion({{ $suggestion->id }})"
                                        wire:confirm="{{ __('pages/suggestions/index.confirm_delete') }}"
                                        class="px-2.5 py-1 text-[11px] font-semibold text-rose-400 hover:text-rose-300 bg-rose-950/40 hover:bg-rose-950/70 border border-rose-800/50 rounded-lg transition cursor-pointer">
                                    {{ __('pages/suggestions/index.delete') }}
                                </button>
                            </div>
                        @endif
                    </div>

                    @if($suggestion->description)
                        <p class="text-xs text-gray-400 line-clamp-2 mb-2">{{ $suggestion->description }}</p>
                    @endif

                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-gray-500">
                        <span>
                            {{ __('pages/suggestions/index.suggested_by') }}:
                            <strong class="text-gray-400">
                                @if($suggestion->author)
                                    <a href="{{ route('profile.show', ['id' => $suggestion->author->id]) }}" class="hover:text-white transition">
                                        {{ $suggestion->author->name }}
                                    </a>
                                @else
                                    <span>{{ __('pages/suggestions/index.deleted_user') }}</span>
                                @endif
                            </strong>
                        </span>
                        <span class="hidden sm:inline">•</span>
                        <span>{{ $suggestion->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8 bg-[#0f1526] border border-slate-800 rounded-xl text-center text-gray-500 text-xs">
                {{ __('pages/suggestions/index.empty_state') }}
            </div>
        @endforelse
    </div>

    <!-- الترقيم التلقائي -->
    <div class="mt-6">
        {{ $suggestions->links() }}
    </div>

    <!-- النافذة المنبثقة لإضافة أو تعديل اقتراح Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
            <div class="bg-[#0f1526] border border-slate-800 rounded-2xl w-full max-w-lg p-6 shadow-2xl relative" @click.outside="$wire.closeModal()">
                <div class="flex justify-between items-center pb-4 border-b border-slate-800 mb-4">
                    <h3 class="text-base font-bold text-gray-200">
                        {{ $editingSuggestionId ? __('pages/suggestions/index.edit_modal_title') : __('pages/suggestions/index.create_modal_title') }}
                    </h3>
                    <button type="button" wire:click="closeModal" class="text-gray-500 hover:text-white cursor-pointer">&times;</button>
                </div>

                <form wire:submit.prevent="saveSuggestion" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/suggestions/index.field_title') }} *</label>
                        <input type="text" wire:model="title" class="w-full bg-slate-900 border border-slate-800 text-gray-200 text-xs rounded-lg p-3 focus:outline-none focus:border-red-600" placeholder="{{ __('pages/suggestions/index.placeholder_title') }}" />
                        @error('title') <span class="text-rose-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">{{ __('pages/suggestions/index.field_description') }}</label>
                        <textarea wire:model="description" rows="4" class="w-full bg-slate-900 border border-slate-800 text-gray-200 text-xs rounded-lg p-3 focus:outline-none focus:border-red-600" placeholder="{{ __('pages/suggestions/index.placeholder_description') }}"></textarea>
                        @error('description') <span class="text-rose-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 text-xs font-semibold text-gray-400 hover:text-white bg-slate-900 rounded-lg border border-slate-800 cursor-pointer">
                            {{ __('pages/suggestions/index.cancel') }}
                        </button>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 disabled:opacity-50 rounded-lg shadow-lg shadow-red-900/30 cursor-pointer">
                            {{ $editingSuggestionId ? __('pages/suggestions/index.save_changes') : __('pages/suggestions/index.submit_suggestion') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>


@script
<script>
    window.addEventListener('swal', (event) => {
        const payload = Array.isArray(event.detail) ? event.detail[0] : event.detail;
        if (!payload || typeof Swal === 'undefined') return;

        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: payload.icon || 'success',
            title: payload.title || payload.text || '',
            text: payload.title && payload.text ? payload.text : '',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#0f1526',
            color: '#f1f5f9',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
    });
</script>
@endscript