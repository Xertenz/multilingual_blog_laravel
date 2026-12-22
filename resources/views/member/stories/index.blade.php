@extends('layouts.main')

@section('title', __('pages/stories/my-stories.title'))

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <div class="bg-[#0f1526] border border-slate-800 rounded-xl px-5 py-4 mb-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-sm shrink-0"></span>
                <h1 class="text-lg md:text-xl font-bold text-white tracking-wide">
                    {{ __('pages/stories/my-stories.heading') }}
                </h1>
            </div>
            <p class="text-gray-400 text-xs max-w-2xl leading-relaxed">
                {{ __('pages/stories/my-stories.subtitle') }}
            </p>
        </div>

        <div class="shrink-0 self-start sm:self-center">
            <a href="{{ route('member.stories.create') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-semibold transition">
                {{ __('pages/stories/my-stories.new_story') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-emerald-700/60 bg-emerald-950/50 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div class="mb-4 rounded-lg border border-sky-700/60 bg-sky-950/50 px-4 py-3 text-sm text-sky-300">
            {{ session('info') }}
        </div>
    @endif

    {{-- Status Filters --}}
    <div class="flex flex-wrap items-center gap-2 mb-6">
        @php
            $statuses = [
                null        => __('pages/stories/my-stories.filter_all'),
                'draft'     => __('pages/stories/my-stories.filter_draft'),
                'pending'   => __('pages/stories/my-stories.filter_pending'),
                'published' => __('pages/stories/my-stories.filter_published'),
                'rejected'  => __('pages/stories/my-stories.filter_rejected'),
            ];
        @endphp
        @foreach($statuses as $value => $label)
            @php
                $isActive = ($statusFilter === $value) || ($value === null && empty($statusFilter));
                $url = $value ? route('member.stories.index', ['status' => $value]) : route('member.stories.index');
            @endphp
            <a href="{{ $url }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition {{ $isActive ? 'bg-slate-800 text-white border-slate-600' : 'bg-slate-900/60 text-slate-400 border-slate-800 hover:text-white' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-[#0f1526] border border-slate-800 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/90 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-4 py-3">{{ __('pages/stories/my-stories.col_story') }}</th>
                        <th class="px-4 py-3">{{ __('pages/stories/my-stories.col_type') }}</th>
                        <th class="px-4 py-3">{{ __('pages/stories/my-stories.col_locale') }}</th>
                        <th class="px-4 py-3">{{ __('pages/stories/my-stories.col_chapters') }}</th>
                        <th class="px-4 py-3">{{ __('pages/stories/my-stories.col_status') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('pages/stories/my-stories.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($stories as $story)
                        @php
                            $statusVal = $story->status instanceof \App\Enums\ContentStatus
                                ? $story->status->value
                                : (string) $story->status;

                            $badgeClass = match ($statusVal) {
                                'published' => 'bg-emerald-950/70 text-emerald-300 border-emerald-800',
                                'pending'   => 'bg-amber-950/70 text-amber-300 border-amber-800',
                                'rejected'  => 'bg-rose-950/70 text-rose-300 border-rose-800',
                                default     => 'bg-slate-800 text-slate-300 border-slate-700',
                            };

                            $statusLabel = match ($statusVal) {
                                'published' => __('pages/stories/my-stories.filter_published'),
                                'pending'   => __('pages/stories/my-stories.filter_pending'),
                                'rejected'  => __('pages/stories/my-stories.filter_rejected'),
                                default     => __('pages/stories/my-stories.filter_draft'),
                            };

                            $categoryName = $story->category?->currentTranslation?->name
                                ?? $story->category?->translations->firstWhere('locale', app()->getLocale())?->name
                                ?? $story->category?->label;
                        @endphp
                        <tr class="hover:bg-slate-900/40">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-white">{{ $story->title }}</div>
                                @if($categoryName)
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $categoryName }}</div>
                                @endif
                                @if($statusVal === 'rejected' && $story->rejection_reason)
                                    <div class="text-xs text-rose-400 mt-1">
                                        {{ __('pages/stories/my-stories.rejection_reason', ['reason' => $story->rejection_reason]) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                {{ $story->type === 'novel' ? __('pages/stories/my-stories.novel') : __('pages/stories/my-stories.short_story') }}
                            </td>
                            <td class="px-4 py-3.5 text-xs uppercase">{{ $story->locale }}</td>
                            <td class="px-4 py-3.5 text-xs">{{ $story->chapters_count }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2 flex-wrap">
                                    @php
                                        $hideChaptersButton = $story->type === 'short_story'
                                            && (bool) $story->is_completed
                                            && (int) $story->chapters_count === 0;
                                    @endphp

                                    @unless($hideChaptersButton)
                                        <a href="{{ route('member.stories.chapters.index', $story) }}"
                                        class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-xs text-slate-200">
                                            {{ __('pages/stories/my-stories.chapters') }}
                                        </a>
                                    @endunless
                                    <a href="{{ route('member.stories.edit', $story) }}"
                                       class="px-2.5 py-1 rounded bg-indigo-600/80 hover:bg-indigo-600 text-xs text-white">
                                        {{ __('pages/stories/my-stories.edit') }}
                                    </a>
                                    @if(in_array($statusVal, ['draft', 'rejected'], true))
                                        <form action="{{ route('member.stories.submit', $story) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded bg-amber-600/80 hover:bg-amber-600 text-xs text-white">
                                                {{ __('pages/stories/my-stories.submit') }}
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('member.stories.destroy', $story) }}" method="POST" class="inline"
                                          onsubmit="return confirm('{{ __('pages/stories/my-stories.confirm_delete') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded bg-rose-900/70 hover:bg-rose-800 text-xs text-rose-200">
                                            {{ __('pages/stories/my-stories.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-400">
                                {{ __('pages/stories/my-stories.empty_prefix') }} <strong>{{ __('pages/stories/my-stories.new_story') }}</strong> {{ __('pages/stories/my-stories.empty_suffix') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $stories->links() }}
    </div>
</div>
@endsection