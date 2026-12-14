<div class="max-w-7xl mx-auto px-4 py-8 bg-[#0a0f1f] text-slate-200 rounded-2xl" style="color: #e2e8f0;">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 pb-4 border-b border-slate-800 gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-xl sm:text-2xl font-bold text-white tracking-wide" style="color: #ffffff;">
                    {{ __('pages/admin/case_moderation.page_title') }}
                </h1>
            </div>
            <p class="text-xs text-slate-300 mt-1" style="color: #cbd5e1;">
                {{ __('pages/admin/case_moderation.page_subtitle') }}
            </p>
        </div>

        <!-- Filter tabs by moderation status -->
        <div class="flex items-center gap-1.5 bg-[#0f1526] p-1 rounded-xl border border-slate-800 text-xs flex-wrap">
            <button type="button"
                    wire:click="$set('filter', 'pending')"
                    class="px-4 py-2 rounded-lg font-semibold transition cursor-pointer {{ $filter === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}"
                    style="color: {{ $filter === 'pending' ? '#ffffff' : '#cbd5e1' }};">
                {{ __('pages/admin/case_moderation.filter_pending') }}
            </button>
            <button type="button"
                    wire:click="$set('filter', 'approved')"
                    class="px-4 py-2 rounded-lg font-semibold transition cursor-pointer {{ $filter === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}"
                    style="color: {{ $filter === 'approved' ? '#ffffff' : '#cbd5e1' }};">
                {{ __('pages/admin/case_moderation.filter_approved') }}
            </button>
            <button type="button"
                    wire:click="$set('filter', 'rejected')"
                    class="px-4 py-2 rounded-lg font-semibold transition cursor-pointer {{ $filter === 'rejected' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}"
                    style="color: {{ $filter === 'rejected' ? '#ffffff' : '#cbd5e1' }};">
                {{ __('pages/admin/case_moderation.filter_rejected') }}
            </button>
        </div>
    </div>

    <!-- Flash messages -->
    @if (session()->has('message'))
        <div class="mb-6 p-3.5 bg-emerald-950/80 border border-emerald-800/70 text-emerald-300 rounded-xl text-xs font-medium" style="color: #6ee7b7;">
            {{ session('message') }}
        </div>
    @endif

    <!-- Cases table -->
    <div class="bg-[#0f1526] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs" style="color: #e2e8f0;">
                <thead class="bg-slate-950/90 text-slate-300 uppercase tracking-wider border-b border-slate-800" style="color: #cbd5e1;">
                    <tr>
                        <th class="px-4 py-3.5 text-start" style="color: #cbd5e1;">{{ __('pages/admin/case_moderation.col_case') }}</th>
                        <th class="px-4 py-3.5 text-start" style="color: #cbd5e1;">{{ __('pages/admin/case_moderation.col_category') }}</th>
                        <th class="px-4 py-3.5 text-start" style="color: #cbd5e1;">{{ __('pages/admin/case_moderation.col_author') }}</th>
                        <th class="px-4 py-3.5 text-start" style="color: #cbd5e1;">{{ __('pages/admin/case_moderation.col_date') }}</th>
                        <th class="px-4 py-3.5 text-center" style="color: #cbd5e1;">{{ __('pages/admin/case_moderation.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @forelse($cases as $case)
                        @php
                            $catTrans = $case->category?->translations->where('locale', app()->getLocale())->first()
                                     ?? $case->category?->translations->first();
                            $statusValue = $case->moderation_status instanceof \BackedEnum
                                ? $case->moderation_status->value
                                : $case->moderation_status;
                        @endphp
                        <tr class="hover:bg-slate-800/40 transition-colors" wire:key="moderation-case-{{ $case->id }}">
                            <!-- Title and brief summary -->
                            <td class="px-4 py-4 max-w-md">
                                <h4 class="font-bold text-white text-sm mb-1 line-clamp-1" style="color: #ffffff;">
                                    {{ $case->title }}
                                </h4>
                                <p class="text-slate-300 text-xs line-clamp-2 leading-relaxed" style="color: #cbd5e1;">
                                    {{ Str::limit(strip_tags($case->body), 100) }}
                                </p>
                            </td>

                            <!-- Category -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-900 text-red-400 border border-slate-800 font-semibold" style="color: #f87171;">
                                    {{ $catTrans->name ?? ($case->category?->label ?? __('pages/admin/case_moderation.general')) }}
                                </span>
                            </td>

                            <!-- Author -->
                            <td class="px-4 py-4 whitespace-nowrap font-medium text-slate-200" style="color: #e2e8f0;">
                                {{ $case->author?->name ?? ($case->user?->name ?? __('pages/admin/case_moderation.unknown')) }}
                            </td>

                            <!-- Date -->
                            <td class="px-4 py-4 whitespace-nowrap text-slate-400" style="color: #94a3b8;">
                                {{ $case->created_at?->diffForHumans() }}
                            </td>

                            <!-- Moderation actions -->
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if($statusValue !== 'approved')
                                        <button type="button"
                                                wire:click="approveCase({{ $case->id }})"
                                                class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg font-bold transition cursor-pointer"
                                                style="color: #ffffff;">
                                            {{ __('pages/admin/case_moderation.approve') }} &#10003;
                                        </button>
                                    @endif

                                    @if($statusValue !== 'rejected')
                                        <button type="button"
                                                wire:click="rejectCase({{ $case->id }})"
                                                wire:confirm="{{ __('pages/admin/case_moderation.confirm_reject_case') }}"
                                                class="px-3 py-1.5 bg-rose-600 hover:bg-rose-500 text-white rounded-lg font-bold transition cursor-pointer"
                                                style="color: #ffffff;">
                                            {{ __('pages/admin/case_moderation.reject') }} &#10005;
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-300" style="color: #cbd5e1;">
                                {{ __('pages/admin/case_moderation.empty_cases_message') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $cases->links() }}
    </div>

</div>