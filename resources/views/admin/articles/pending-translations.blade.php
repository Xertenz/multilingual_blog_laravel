@extends('layouts.admin.master')

@section('title', 'Pending Article Translations')

@section('content')
    {{-- Header Actions --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800">Pending Article Translations</h2>
            <p class="text-sm text-slate-500">Review, edit, approve, or reject article translations submitted by writers.</p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.articles.pending') }}"
               class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 font-medium text-sm px-4 py-2 rounded-lg transition-all whitespace-nowrap">
                Pending Articles
            </a>
            <a href="{{ route('admin.articles.index') }}"
               class="bg-slate-600 hover:bg-slate-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all whitespace-nowrap">
                &larr; All Articles
            </a>
        </div>
    </div>

    {{-- Translations Table Container --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] table-fixed text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-20 text-start">ID</th>
                        <th class="py-3.5 px-4 w-44 text-start">Article</th>
                        <th class="py-3.5 px-3 w-24 text-center">Lang</th>
                        <th class="py-3.5 px-4 text-start">Translation &amp; Reason</th>
                        <th class="py-3.5 px-3 w-28 text-center">Status</th>
                        <th class="py-3.5 px-4 w-36 text-start">Writer</th>
                        <th class="py-3.5 px-4 w-32 text-start">Updated</th>
                        <th class="py-3.5 px-4 w-64 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($translations as $translation)
                    @php
                        $statusValue = $translation->status instanceof \BackedEnum
                            ? $translation->status->value
                            : (string) ($translation->status ?? '');
                        $parentStatus = $translation->article?->status instanceof \BackedEnum
                            ? $translation->article->status->value
                            : (string) ($translation->article?->status ?? '');
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors align-top">
                        <td class="py-4 px-4 text-xs font-mono text-slate-500 whitespace-nowrap">
                            #{{ $translation->id }}
                        </td>

                        <td class="py-4 px-4 min-w-0">
                            <div class="font-medium text-slate-700 break-words leading-snug">
                                {{ $translation->article?->label ?? '—' }}
                            </div>
                            @if($parentStatus)
                                <span class="inline-flex items-center mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold border whitespace-nowrap
                                    {{ $parentStatus === 'published' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    Parent: {{ ucfirst($parentStatus) }}
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                {{ strtoupper($translation->locale) }}
                            </span>
                        </td>

                        <td class="py-4 px-4 min-w-0">
                            <div class="font-semibold text-slate-800 break-words leading-snug">
                                {{ $translation->title }}
                            </div>
                            @if(!empty($translation->rejection_reason))
                                <div class="mt-2 rounded-lg bg-rose-50/80 border border-rose-200/80 px-2.5 py-1.5 text-xs text-rose-700 break-words leading-relaxed">
                                    <span class="font-semibold">Reason:</span> {{ $translation->rejection_reason }}
                                </div>
                            @endif
                        </td>

                        <td class="py-4 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border
                                {{ $statusValue === 'rejected'
                                    ? 'bg-rose-50 text-rose-700 border-rose-200'
                                    : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ ucfirst($statusValue) }}
                            </span>
                        </td>

                        <td class="py-4 px-4 text-slate-600 min-w-0">
                            <div class="truncate" title="{{ $translation->author->name ?? 'Unknown' }}">
                                {{ $translation->author->name ?? 'Unknown' }}
                            </div>
                        </td>

                        <td class="py-4 px-4 text-xs text-slate-500 whitespace-nowrap">
                            {{ $translation->updated_at?->diffForHumans() }}
                        </td>

                        <td class="py-4 px-4 text-end whitespace-nowrap">
                            <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                <a href="{{ route('admin.articles-trans.edit', $translation->id) }}"
                                   class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors shrink-0">
                                    Review
                                </a>

                                <form method="POST" action="{{ route('admin.articles-trans.approve', $translation->id) }}" class="inline shrink-0">
                                    @csrf
                                    <button type="submit"
                                            class="bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        Approve
                                    </button>
                                </form>

                                <button type="button"
                                        data-action="{{ route('admin.articles-trans.reject', $translation->id) }}"
                                        data-reason="{{ $translation->rejection_reason ?? '' }}"
                                        onclick="openRejectModalFromBtn(this)"
                                        class="bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer shrink-0">
                                    Reject
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <span class="text-3xl mb-2">📥</span>
                                <p class="text-sm font-medium text-slate-600">No pending or rejected translations</p>
                                <p class="text-xs text-slate-400 mt-1">All article translations have been reviewed.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $translations->links() }}
    </div>

    {{-- Reject Modal --}}
    <div id="rejectTranslationModal"
         class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4"
         onclick="if (event.target === this) closeRejectModal();">
        <div class="bg-white rounded-xl shadow-xl border border-slate-200 w-full max-w-md p-5">
            <h3 class="text-base font-bold text-slate-800 mb-1">Reject Translation</h3>
            <p class="text-xs text-slate-500 mb-3">Optional: explain what needs to be fixed before re-submitting.</p>

            <form id="rejectTranslationForm" method="POST" action="">
                @csrf
                <textarea name="rejection_reason"
                          id="rejectReasonInput"
                          rows="4"
                          maxlength="1000"
                          class="w-full rounded-lg border border-slate-300 text-sm p-2.5 text-slate-800 focus:outline-none focus:border-rose-500"
                          placeholder="Write rejection reason..."></textarea>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button"
                            onclick="closeRejectModal()"
                            class="px-3.5 py-1.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-medium cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium cursor-pointer">
                        Confirm Reject
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openRejectModalFromBtn(button) {
        const modal = document.getElementById('rejectTranslationModal');
        const form = document.getElementById('rejectTranslationForm');
        const textarea = document.getElementById('rejectReasonInput');

        form.action = button.dataset.action || '';
        textarea.value = button.dataset.reason || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        textarea.focus();
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectTranslationModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeRejectModal();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.showToast === 'function') {
            @if(session('success'))
                window.showToast({ icon: 'success', title: 'Success', text: @json(session('success')) });
            @elseif(session('error'))
                window.showToast({ icon: 'error', title: 'Error', text: @json(session('error')) });
            @elseif($errors->any())
                window.showToast({ icon: 'error', title: 'Validation Error', text: @json($errors->first()) });
            @endif
        }
    });
</script>
@endpush