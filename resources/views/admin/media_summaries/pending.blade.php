@extends('layouts.admin.master')
@section('title', __('pages/admin/media_summaries.page_title_pending'))

@section('content')
@php
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

<div class="container mx-auto pb-8 px-4 max-w-6xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/media_summaries.page_heading_pending') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/media_summaries.page_subtitle_pending') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.media-summaries.pending-translations') }}"
               class="text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-1.5 rounded-lg whitespace-nowrap">
                {{ __('pages/admin/media_summaries.pending_translations') }}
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
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_cover') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_internal_title') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_category') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_creator') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_translations') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/media_summaries.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($summaries as $summary)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="w-14 h-10 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                                    @if($summary->getFirstMediaUrl('featured_imgs'))
                                        <img src="{{ $summary->getFirstMediaUrl('featured_imgs') }}"
                                             class="w-full h-full object-cover" alt="{{ __('pages/admin/media_summaries.cover_alt') }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-[10px]">{{ __('pages/admin/media_summaries.no_image') }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $summary->label }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                                {{ $summary->category?->currentTranslation?->name ?? $summary->category?->label ?? __('pages/admin/media_summaries.no_category') }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                                {{ $summary->author?->name ?? __('pages/admin/media_summaries.no_name') }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($summary->translations as $trans)
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ strtoupper($trans->locale) }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-end whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.media-summaries.edit', $summary->id) }}"
                                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded-lg text-xs font-medium">
                                        {{ __('pages/admin/media_summaries.edit_main') }}
                                    </a>
                                    <form action="{{ route('admin.media-summaries.approve', $summary->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded-lg text-xs font-semibold cursor-pointer">
                                            {{ __('pages/admin/media_summaries.approve') }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.media-summaries.reject', $summary->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1 rounded-lg text-xs font-semibold cursor-pointer">
                                            {{ __('pages/admin/media_summaries.reject') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-sm text-slate-500">
                                {{ __('pages/admin/media_summaries.no_pending_summaries') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $summaries->links() }}</div>
</div>
@endsection