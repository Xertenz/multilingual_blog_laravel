@extends('layouts.admin.master')
@section('title', __('pages/admin/community_cases.page_title'))

@section('content')
    @php
        $statusLabels = [
            'pending'  => __('pages/admin/community_cases.status_pending'),
            'approved' => __('pages/admin/community_cases.status_approved'),
            'rejected' => __('pages/admin/community_cases.status_rejected'),
        ];
    @endphp

    <div class="flex justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ __('pages/admin/community_cases.page_title') }}</h2>
            <p class="text-sm text-slate-500">{{ __('pages/admin/community_cases.page_subtitle') }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 whitespace-nowrap">
                {{ __('pages/admin/community_cases.total_count', ['count' => $cases->total()]) }}
            </span>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4">
        <form method="GET" action="{{ route('admin.community-cases.index') }}" class="flex flex-wrap items-center gap-3">
            {{-- Search --}}
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('pages/admin/community_cases.search_placeholder') }}"
                       class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3">
            </div>

            {{-- Category Filter --}}
            <select name="category" class="rounded-lg border border-slate-300 text-sm py-2 px-3 bg-white">
                <option value="">{{ __('pages/admin/community_cases.all_categories') }}</option>
                @foreach($categories as $cat)
                    @php $catName = $cat->translations->firstWhere('locale', app()->getLocale())?->name ?? $cat->label; @endphp
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $catName }}
                    </option>
                @endforeach
            </select>

            {{-- Status Filter --}}
            <select name="status" class="rounded-lg border border-slate-300 text-sm py-2 px-3 bg-white">
                <option value="">{{ __('pages/admin/community_cases.all_statuses') }}</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('pages/admin/community_cases.status_pending') }}</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('pages/admin/community_cases.status_approved') }}</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('pages/admin/community_cases.status_rejected') }}</option>
            </select>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg cursor-pointer">
                {{ __('pages/admin/community_cases.filter_btn') }}
            </button>
            <a href="{{ route('admin.community-cases.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
                {{ __('pages/admin/community_cases.reset_btn') }}
            </a>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/community_cases.col_title') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/community_cases.col_author') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/community_cases.col_category') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/community_cases.col_status') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/community_cases.col_stats') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/community_cases.col_date') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/community_cases.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($cases as $case)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- Title --}}
                            <td class="py-3 px-4 font-medium text-slate-800 max-w-xs">
                                <a href="{{ route('community.cases.show', ['id' => $case->id, 'slug' => $case->slug]) }}" target="_blank"
                                   class="hover:text-red-600 transition line-clamp-2">
                                    {{ $case->title }}
                                </a>
                            </td>

                            {{-- Author --}}
                            <td class="py-3 px-4 text-slate-600 text-xs whitespace-nowrap">
                                {{ $case->author->name ?? __('pages/admin/community_cases.unknown_author') }}
                            </td>

                            {{-- Category --}}
                            <td class="py-3 px-4 whitespace-nowrap">
                                @php $catTrans = $case->category?->translations->firstWhere('locale', app()->getLocale()) ?? $case->category?->translations->first(); @endphp
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs font-semibold border border-slate-200">
                                    {{ $catTrans->name ?? __('pages/admin/community_cases.general_category') }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="py-3 px-4 whitespace-nowrap">
                                @php $status = $case->moderation_status?->value ?? $case->moderation_status; @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border
                                    {{ $status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200') }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $status === 'approved' ? 'bg-emerald-500' : ($status === 'pending' ? 'bg-amber-500' : 'bg-rose-500') }}"></span>
                                    {{ $statusLabels[$status] ?? ($status ? ucfirst((string) $status) : '-') }}
                                </span>
                            </td>

                            {{-- Stats --}}
                            <td class="py-3 px-4 text-xs text-slate-500 whitespace-nowrap">
                                &#128172; {{ $case->comments_count ?? 0 }}
                                &#128065; {{ $case->views_count ?? 0 }}
                            </td>

                            {{-- Date --}}
                            <td class="py-3 px-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $case->created_at?->diffForHumans() }}
                            </td>

                            {{-- Actions --}}
                            <td class="py-3 px-4 text-end whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    @if($status === 'pending')
                                        <form action="{{ route('admin.community-cases.approve', $case->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg text-xs font-medium cursor-pointer">
                                                {{ __('pages/admin/community_cases.approve_btn') }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.community-cases.reject', $case->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 px-2.5 py-1 rounded-lg text-xs font-medium cursor-pointer">
                                                {{ __('pages/admin/community_cases.reject_btn') }}
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.community-cases.destroy', $case->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('{{ addslashes(__('pages/admin/community_cases.confirm_delete_case')) }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium cursor-pointer">
                                            {{ __('pages/admin/community_cases.delete_btn') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400 text-sm">
                                <div class="flex flex-col items-center">
                                    <span class="text-3xl mb-2">&#128373;</span>
                                    <p class="font-medium text-slate-600">{{ __('pages/admin/community_cases.empty_title') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cases->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $cases->links() }}
            </div>
        @endif
    </div>
@endsection