@extends('layouts.admin.master')

@section('title', __('pages/admin/suggestions.page_title'))

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        /* تنسيق شريط التمرير الأفقي للجدول */
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
@endpush

@section('content')
<div class="container mx-auto pb-8 px-4">

    {{-- Header Actions --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800">{{ __('pages/admin/suggestions.page_heading') }}</h1>
            <p class="text-sm text-slate-500">{{ __('pages/admin/suggestions.page_subtitle') }}</p>
        </div>
    </div>

    {{-- Suggestions Table Container --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-start border-collapse min-w-[850px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-6 w-28 text-start">{{ __('pages/admin/suggestions.col_id_locale') }}</th>
                        <th class="py-3 px-6 text-start">{{ __('pages/admin/suggestions.col_title_description') }}</th>
                        <th class="py-3 px-6 w-44 text-start">{{ __('pages/admin/suggestions.col_suggested_by') }}</th>
                        <th class="py-3 px-6 text-center w-24">{{ __('pages/admin/suggestions.col_votes') }}</th>
                        <th class="py-3 px-6 text-center w-32">{{ __('pages/admin/suggestions.col_status') }}</th>
                        <th class="py-3 px-6 text-end w-48">{{ __('pages/admin/suggestions.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($suggestions as $suggestion)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3.5 px-6 text-xs text-slate-500 whitespace-nowrap">
                                <span class="font-bold text-slate-700">#{{ $suggestion->id }}</span>
                                <div class="mt-1">
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 uppercase border border-slate-200">
                                        {{ $suggestion->locale }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-6">
                                <p class="font-semibold text-slate-800">{{ $suggestion->title }}</p>
                                @if($suggestion->description)
                                    <p class="text-xs text-slate-500 line-clamp-1 mt-0.5 max-w-md">{{ $suggestion->description }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-slate-600 text-xs whitespace-nowrap">
                                <span class="font-medium text-slate-700 block truncate max-w-[140px]">{{ $suggestion->author->name ?? __('pages/admin/suggestions.unknown_author') }}</span>
                                <span class="block text-slate-400 text-[11px]">{{ $suggestion->created_at?->diffForHumans() }}</span>
                            </td>
                            <td class="py-3.5 px-6 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-red-50 text-red-600 border border-red-200 inline-block">
                                    &#128293; {{ $suggestion->votes_count }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-center whitespace-nowrap">
                                @php $statusValue = $suggestion->status?->value; @endphp
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold border inline-block
                                    {{ $statusValue === \App\Enums\SuggestionStatus::PENDING->value ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                    {{ $statusValue === \App\Enums\SuggestionStatus::APPROVED->value ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                                    {{ $statusValue === \App\Enums\SuggestionStatus::WRITTEN->value ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}">
                                    {{ $suggestion->status?->label() ?? ($statusValue ? ucfirst((string) $statusValue) : '-') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-end whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- تحديث الحالة عبر Form سريع --}}
                                    <form action="{{ route('admin.suggestions.status', $suggestion->id) }}" method="POST" class="inline-flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-lg px-2 py-1 focus:outline-none focus:border-indigo-500 cursor-pointer">
                                            @foreach(\App\Enums\SuggestionStatus::cases() as $statusCase)
                                                <option value="{{ $statusCase->value }}" {{ $statusValue === $statusCase->value ? 'selected' : '' }}>
                                                    {{ $statusCase->label() }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    {{-- زر الحذف --}}
                                    <form action="{{ route('admin.suggestions.destroy', $suggestion->id) }}" method="POST" class="inline js-delete-suggestion-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 px-2 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                            {{ __('pages/admin/suggestions.delete_btn') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-3xl mb-2">&#128194;</span>
                                    <p class="text-sm font-medium text-slate-600">{{ __('pages/admin/suggestions.empty_suggestions_title') }}</p>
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
        {{ $suggestions->links() }}
    </div>
</div>
@endsection

@push('scripts')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const confirmDeleteMsg = @json(__('pages/admin/suggestions.confirm_delete_suggestion'));

            document.querySelectorAll('.js-delete-suggestion-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (!window.confirm(confirmDeleteMsg)) {
                        e.preventDefault();
                    }
                });
            });

            @if(session('success'))
                if (typeof showToast === 'function') {
                    showToast('success', @json(session('success')));
                }
            @endif
        });
    </script>
@endpush