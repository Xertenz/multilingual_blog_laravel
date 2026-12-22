@extends('layouts.main')

@section('title', __('pages/stories/chapters.index_title', ['story' => $story->title]))

@section('content')
@php
    $isLockedShortStory = $story->type === 'short_story'
        && (bool) $story->is_completed
        && $chapters->total() === 0;
@endphp

<div class="container mx-auto px-4 py-8 max-w-5xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('member.stories.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white">
                &larr; {{ __('pages/stories/chapters.back_to_my_stories') }}
            </a>
            <h1 class="text-2xl font-bold text-white mt-2">{{ __('pages/stories/chapters.index_heading', ['story' => $story->title]) }}</h1>
        </div>

        @unless($isLockedShortStory)
            <a href="{{ route('member.stories.chapters.create', $story) }}"
               class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-sm font-semibold text-white">
                {{ __('pages/stories/chapters.add_chapter') }}
            </a>
        @endunless
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-emerald-700/60 bg-emerald-950/50 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if($story->type === 'short_story' && $chapters->total() === 0)
        <div class="mb-6 rounded-xl border border-sky-800/60 bg-sky-950/30 p-5 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-sm font-bold text-sky-200">
                    {{ __('pages/stories/chapters.short_story_no_chapters_heading') }}
                </h2>
                <a href="{{ route('member.stories.edit', $story) }}"
                   class="px-3.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white">
                    {{ __('pages/stories/chapters.edit_story_synopsis') }}
                </a>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed">
                {{ $story->synopsis ?: __('pages/stories/chapters.no_synopsis') }}
            </p>
        </div>
    @endif

    @unless($isLockedShortStory)
        <div class="bg-[#0f1526] border border-slate-800 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/90 text-xs uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">{{ __('pages/stories/chapters.col_title') }}</th>
                            <th class="px-4 py-3">{{ __('pages/stories/chapters.col_status') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('pages/stories/chapters.col_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($chapters as $chapter)
                            @php
                                $statusVal = $chapter->status instanceof \App\Enums\ContentStatus
                                    ? $chapter->status->value
                                    : (string) $chapter->status;

                                $badgeClass = match ($statusVal) {
                                    'published' => 'bg-emerald-950/70 text-emerald-300 border-emerald-800',
                                    'pending'   => 'bg-amber-950/70 text-amber-300 border-amber-800',
                                    'rejected'  => 'bg-rose-950/70 text-rose-300 border-rose-800',
                                    default     => 'bg-slate-800 text-slate-300 border-slate-700',
                                };

                                $statusLabel = match ($statusVal) {
                                    'published' => __('pages/stories/chapters.status_published'),
                                    'pending'   => __('pages/stories/chapters.status_pending'),
                                    'rejected'  => __('pages/stories/chapters.status_rejected'),
                                    default     => __('pages/stories/chapters.status_draft'),
                                };
                            @endphp
                            <tr class="hover:bg-slate-900/40">
                                <td class="px-4 py-3.5 font-mono text-xs text-slate-400">{{ $chapter->chapter_number }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-white">{{ $chapter->title }}</div>
                                    @if($statusVal === 'rejected' && $chapter->rejection_reason)
                                        <div class="text-xs text-rose-400 mt-1">
                                            {{ __('pages/stories/chapters.rejection_reason_inline', ['reason' => $chapter->rejection_reason]) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('member.stories.chapters.edit', [$story, $chapter]) }}"
                                           class="px-2.5 py-1 rounded bg-indigo-600/80 hover:bg-indigo-600 text-xs text-white">
                                            {{ __('pages/stories/chapters.edit') }}
                                        </a>
                                        @if(in_array($statusVal, ['draft', 'rejected'], true))
                                            <form action="{{ route('member.stories.chapters.submit', [$story, $chapter]) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded bg-amber-600/80 hover:bg-amber-600 text-xs text-white">
                                                    {{ __('pages/stories/chapters.submit') }}
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('member.stories.chapters.destroy', [$story, $chapter]) }}" method="POST" class="inline"
                                              onsubmit="return confirm('{{ __('pages/stories/chapters.confirm_delete') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded bg-rose-900/70 hover:bg-rose-800 text-xs text-rose-200">
                                                {{ __('pages/stories/chapters.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-400">
                                    {{ __('pages/stories/chapters.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $chapters->links() }}
        </div>
    @endunless
</div>
@endsection