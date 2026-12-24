@extends('layouts.admin.master')
@section('title', __('pages/admin/media_summaries.page_title_pending_translations'))

@section('content')
@php
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

<div class="container mx-auto pb-8 px-4 max-w-6xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/media_summaries.page_heading_pending_translations') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/media_summaries.page_subtitle_pending_translations') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.media-summaries.pending') }}"
               class="text-xs font-semibold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3 py-1.5 rounded-lg whitespace-nowrap">
                {{ __('pages/admin/media_summaries.pending_summaries') }}
            </a>
            <a href="{{ route('admin.media-summaries.index') }}"
               class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg whitespace-nowrap">
                {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/media_summaries.back_to_media_summaries') }}
            </a>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_internal_title') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.language') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.title') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_creator') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_status') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/media_summaries.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($translations as $translation)
                        @php
                            $statusVal = $translation->status instanceof \App\Enums\ContentStatus
                                ? $translation->status->value
                                : (string) $translation->status;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors align-top">
                            <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $translation->mediaSummary?->label ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ strtoupper($translation->locale) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 min-w-[220px]">
                                <div class="font-medium">{{ $translation->title }}</div>
                                @if(!empty($translation->rejection_reason))
                                    <div class="text-[11px] text-rose-700 bg-rose-50 border border-rose-200 rounded-md px-2 py-1 mt-1.5">
                                        {{ $translation->rejection_reason }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                                {{ $translation->author?->name ?? __('pages/admin/media_summaries.no_name') }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border
                                    {{ $statusVal === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ $statusVal === 'rejected' ? __('pages/admin/media_summaries.status_rejected') : __('pages/admin/media_summaries.status_pending') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-end whitespace-nowrap">
                                <div class="flex flex-col items-end gap-2">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.media-summaries-trans.edit', $translation->id) }}"
                                           class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded-lg text-xs font-medium">
                                            {{ __('pages/admin/media_summaries.edit') }}
                                        </a>
                                        <form action="{{ route('admin.media-summaries.translations.approve', $translation->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded-lg text-xs font-semibold cursor-pointer">
                                                {{ __('pages/admin/media_summaries.approve') }}
                                            </button>
                                        </form>
                                    </div>

                                    <form action="{{ route('admin.media-summaries.translations.reject', $translation->id) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        <input type="text" name="rejection_reason"
                                               value="{{ old('rejection_reason', $translation->rejection_reason) }}"
                                               placeholder="{{ __('pages/admin/media_summaries.rejection_reason_placeholder') }}"
                                               class="rounded-lg border border-slate-300 text-xs px-2.5 py-1 w-48 focus:border-rose-500 outline-none">
                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-2.5 py-1 rounded-lg text-xs font-semibold cursor-pointer">
                                            {{ __('pages/admin/media_summaries.reject') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-sm text-slate-500">
                                {{ __('pages/admin/media_summaries.no_pending_translations') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $translations->links() }}</div>
</div>
@endsection