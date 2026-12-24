@extends('layouts.admin.master')
@section('title', __('pages/admin/games.page_title_pending'))

@section('content')
@php
    $isRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

<div class="container mx-auto pb-8 px-4 max-w-6xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/games.page_heading_pending') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/games.page_subtitle_pending') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.games.pending-translations') }}"
               class="text-xs font-semibold text-orange-800 bg-orange-50 hover:bg-orange-100 border border-orange-200 px-3 py-1.5 rounded-lg whitespace-nowrap">
                {{ __('pages/admin/games.pending_translations') }}
            </a>
            <a href="{{ route('admin.games.index') }}"
               class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg whitespace-nowrap">
                {!! $isRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/games.back_to_games') }}
            </a>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_cover_img') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_label') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_developer') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_creator') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_translations') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/games.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($games as $game)
                        <tr class="hover:bg-slate-50/70 transition-colors align-middle">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="w-12 h-16 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                    @if($game->getFirstMediaUrl('cover_imgs'))
                                        <img src="{{ $game->getFirstMediaUrl('cover_imgs') }}" alt="{{ __('pages/admin/games.col_cover_img') }}" class="w-full h-full object-cover"/>
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-[10px]">{{ __('pages/admin/games.no_cover') }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $game->label }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                                {{ $game->developer ?? '-' }} ({{ $game->published_year ?? '-' }})
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                                {{ $game->author?->name ?? __('pages/admin/games.no_name') }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1 flex-wrap">
                                    @forelse($game->translations as $trans)
                                        <span class="px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ strtoupper($trans->locale) }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-end whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.games.edit', $game->id) }}"
                                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded-lg text-xs font-medium">
                                        {{ __('pages/admin/games.edit_main') }}
                                    </a>
                                    <form action="{{ route('admin.games.approve', $game->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded-lg text-xs font-semibold cursor-pointer">
                                            {{ __('pages/admin/games.approve') }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.games.reject', $game->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1 rounded-lg text-xs font-semibold cursor-pointer">
                                            {{ __('pages/admin/games.reject') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-sm text-slate-500">
                                {{ __('pages/admin/games.no_pending_games') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $games->links() }}</div>
</div>
@endsection