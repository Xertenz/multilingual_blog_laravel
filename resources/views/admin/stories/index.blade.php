@extends('layouts.admin.master')

@section('title', __('pages/admin/stories.index_title'))

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ __('pages/admin/stories.index_title') }}</h1>
            <p class="text-sm text-slate-500 mt-1">{{ __('pages/admin/stories.index_subtitle') }}</p>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.stories.index') }}"
          class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/stories.search_label') }}</label>
            <input type="text" id="search" name="search" value="{{ $search }}" placeholder="{{ __('pages/admin/stories.search_placeholder') }}"
                   class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/stories.status_label') }}</label>
            <select id="status" name="status"
                    class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 bg-white focus:border-indigo-500 focus:outline-none">
                <option value="">{{ __('pages/admin/stories.all_statuses') }}</option>
                @foreach(['draft' => __('pages/admin/stories.status_draft'), 'pending' => __('pages/admin/stories.status_pending'), 'published' => __('pages/admin/stories.status_published'), 'rejected' => __('pages/admin/stories.status_rejected')] as $val => $label)
                    <option value="{{ $val }}" @selected($statusFilter === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="type" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/stories.type_label') }}</label>
            <select id="type" name="type"
                    class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 bg-white focus:border-indigo-500 focus:outline-none">
                <option value="">{{ __('pages/admin/stories.all_types') }}</option>
                <option value="short_story" @selected($typeFilter === 'short_story')>{{ __('pages/admin/stories.short_story') }}</option>
                <option value="novel" @selected($typeFilter === 'novel')>{{ __('pages/admin/stories.novel') }}</option>
            </select>
        </div>

        <div>
            <label for="locale" class="block text-xs font-semibold text-slate-600 mb-1">{{ __('pages/admin/stories.locale_label') }}</label>
            <input type="text" id="locale" name="locale" value="{{ $localeFilter }}" placeholder="{{ __('pages/admin/stories.locale_placeholder') }}"
                   class="w-full rounded-lg border border-slate-300 text-sm py-2 px-3 focus:border-indigo-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2 px-4 rounded-lg transition cursor-pointer">
                {{ __('pages/admin/stories.filter') }}
            </button>
            <a href="{{ route('admin.stories.index') }}"
               class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2 px-3 rounded-lg transition">
                {{ __('pages/admin/stories.reset') }}
            </a>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/stories.col_story') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/stories.col_author') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/stories.col_type') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/stories.col_lang') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/stories.col_chapters') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/stories.col_status') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/stories.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($stories as $story)
                        @php
                            $statusVal = $story->status instanceof \App\Enums\ContentStatus
                                ? $story->status->value
                                : (string) $story->status;

                            $badgeClass = match ($statusVal) {
                                'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                'rejected'  => 'bg-rose-50 text-rose-700 border-rose-200',
                                default     => 'bg-slate-100 text-slate-600 border-slate-200',
                            };

                            $statusLabel = match ($statusVal) {
                                'published' => __('pages/admin/stories.status_published'),
                                'pending'   => __('pages/admin/stories.status_pending'),
                                'rejected'  => __('pages/admin/stories.status_rejected'),
                                default     => __('pages/admin/stories.status_draft'),
                            };

                            $categoryName = $story->category?->currentTranslation?->name
                                ?? $story->category?->translations->firstWhere('locale', app()->getLocale())?->name
                                ?? $story->category?->label;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3 px-4">
                                <a href="{{ route('admin.stories.show', $story) }}" class="font-semibold text-slate-800 hover:text-indigo-600">
                                    {{ $story->title }}
                                </a>
                                @if($categoryName)
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $categoryName }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">
                                <div class="font-medium text-slate-700">{{ $story->author?->name ?? __('pages/admin/stories.unknown_author') }}</div>
                                <div class="text-slate-400">{{ $story->author?->email }}</div>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                                {{ $story->type === 'novel' ? __('pages/admin/stories.novel') : __('pages/admin/stories.short_story') }}
                            </td>
                            <td class="py-3 px-4 text-xs uppercase text-slate-600 whitespace-nowrap">
                                {{ $story->locale }}
                            </td>
                            <td class="py-3 px-4 text-xs whitespace-nowrap">
                                <span class="font-semibold text-slate-700">{{ $story->chapters_count }}</span>
                                @if($story->pending_chapters_count > 0)
                                    <span class="ms-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ __('pages/admin/stories.pending_badge', ['count' => $story->pending_chapters_count]) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-end whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.stories.show', $story) }}"
                                       class="bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 px-2.5 py-1 rounded-lg text-xs font-medium transition">
                                        {{ __('pages/admin/stories.review') }}
                                    </a>
                                    @if($statusVal !== 'published')
                                        <form action="{{ route('admin.stories.approve', $story) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg text-xs font-medium transition cursor-pointer">
                                                {{ __('pages/admin/stories.approve') }}
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.stories.destroy', $story) }}" method="POST" class="inline"
                                          onsubmit="return confirm('{{ __('pages/admin/stories.confirm_delete') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 px-2.5 py-1 rounded-lg text-xs font-medium transition cursor-pointer">
                                            {{ __('pages/admin/stories.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                {{ __('pages/admin/stories.empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stories->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $stories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection