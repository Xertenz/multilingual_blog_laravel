@extends('layouts.admin.master')

@section('title', __('pages/admin/stories.show_title', ['title' => $story->title]))

@section('content')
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

    $storyDir = in_array($story->locale, ['ar', 'fa', 'ur'], true) ? 'rtl' : 'ltr';
@endphp

<div class="p-6 max-w-7xl mx-auto space-y-6 text-start">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b border-slate-200">
        <div class="space-y-1.5 min-w-0">
            <a href="{{ route('admin.stories.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-indigo-600 transition">
                <span class="rtl:rotate-180">&larr;</span>
                <span>{{ __('pages/admin/stories.back_to_stories') }}</span>
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight break-words">
                    {{ $story->title }}
                </h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border shrink-0 {{ $badgeClass }}">
                    {{ $statusLabel }}
                </span>
            </div>
        </div>

        <form action="{{ route('admin.stories.destroy', $story) }}" method="POST"
              onsubmit="return confirm('{{ __('pages/admin/stories.confirm_delete_permanent') }}');"
              class="shrink-0">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-semibold transition cursor-pointer">
                {{ __('pages/admin/stories.delete_story') }}
            </button>
        </form>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Main Grid: Story Info + Moderation Panel --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Story Details --}}
        <section class="lg:col-span-8 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 flex flex-col md:flex-row items-start gap-6">
                {{-- Cover --}}
                <div class="w-36 shrink-0 mx-auto md:mx-0">
                    @if($story->hasMedia('cover_imgs'))
                        <img src="{{ $story->getFirstMediaUrl('cover_imgs') }}" alt="{{ $story->title }}"
                             class="w-36 aspect-[3/4] object-cover rounded-xl border border-slate-200 shadow-xs">
                    @else
                        <div class="w-36 aspect-[3/4] rounded-xl border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-xs text-slate-400">
                            {{ __('pages/admin/stories.no_cover') }}
                        </div>
                    @endif
                </div>

                {{-- Metadata Grid --}}
                <div class="flex-1 w-full space-y-4">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                        <div class="min-w-0">
                            <dt class="text-xs font-medium text-slate-400">{{ __('pages/admin/stories.author') }}</dt>
                            <dd class="font-semibold text-slate-800 truncate">{{ $story->author?->name ?? __('pages/admin/stories.unknown_author') }}</dd>
                            @if($story->author?->email)
                                <dd class="text-xs text-slate-500 truncate">{{ $story->author->email }}</dd>
                            @endif
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-slate-400">{{ __('pages/admin/stories.type_and_status') }}</dt>
                            <dd class="font-semibold text-slate-800">
                                {{ $story->type === 'novel' ? __('pages/admin/stories.novel') : __('pages/admin/stories.short_story') }}
                                <span class="text-slate-400 font-normal">&bull; {{ $story->is_completed ? __('pages/admin/stories.completed') : __('pages/admin/stories.ongoing') }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-slate-400">{{ __('pages/admin/stories.language') }}</dt>
                            <dd class="font-semibold text-slate-800 uppercase">{{ $story->locale }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-slate-400">{{ __('pages/admin/stories.category') }}</dt>
                            <dd class="font-semibold text-slate-800">{{ $categoryName ?? '—' }}</dd>
                        </div>

                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-slate-400">{{ __('pages/admin/stories.created_at') }}</dt>
                            <dd class="text-slate-700">{{ $story->created_at?->format('Y-m-d H:i') ?? '—' }}</dd>
                        </div>
                    </dl>

                    @if($story->tags->isNotEmpty())
                        <div class="pt-2 border-t border-slate-100 flex flex-wrap gap-1.5">
                            @foreach($story->tags as $tag)
                                @php
                                    $tagName = $tag->currentTranslation?->name
                                        ?? $tag->translations->firstWhere('locale', app()->getLocale())?->name
                                        ?? $tag->label;
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                    #{{ $tagName }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Synopsis --}}
            <div class="px-6 py-5 bg-slate-50/70 border-t border-slate-200 space-y-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('pages/admin/stories.synopsis') }}</h2>
                <p dir="{{ $storyDir }}"
                   class="text-sm text-slate-700 leading-7 whitespace-pre-line">
                    {{ $story->synopsis ?: __('pages/admin/stories.no_synopsis') }}
                </p>
            </div>

            @if($story->rejection_reason)
                <div class="mx-6 mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <span class="font-bold">{{ __('pages/admin/stories.current_rejection_reason') }}</span> {{ $story->rejection_reason }}
                </div>
            @endif
        </section>

        {{-- Moderation Panel --}}
        <aside class="lg:col-span-4 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5 lg:sticky lg:top-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-slate-900">{{ __('pages/admin/stories.moderation_title') }}</h2>
                <span class="text-xs text-slate-400">{{ __('pages/admin/stories.chapters_total_short', ['count' => $story->chapters->count()]) }}</span>
            </div>

            @if($statusVal !== 'published')
                <form action="{{ route('admin.stories.approve', $story) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                        {{ __('pages/admin/stories.approve_publish_story') }}
                    </button>
                </form>
            @endif

            <form action="{{ route('admin.stories.reject', $story) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label for="rejection_reason" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        {{ __('pages/admin/stories.rejection_reason_label') }}
                    </label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="4" required minlength="5"
                              placeholder="{{ __('pages/admin/stories.rejection_reason_placeholder') }}"
                              class="w-full rounded-xl border border-slate-300 text-sm p-3 text-slate-800 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/15 focus:outline-none">{{ old('rejection_reason') }}</textarea>
                </div>
                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                    {{ __('pages/admin/stories.reject_story') }}
                </button>
            </form>
        </aside>
    </div>

    {{-- Chapters List --}}
    <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">{{ __('pages/admin/stories.chapters_heading') }}</h2>
            <span class="text-xs font-semibold text-slate-500">{{ __('pages/admin/stories.chapters_total_label', ['count' => $story->chapters->count()]) }}</span>
        </div>

        <div class="divide-y divide-slate-200/80">
            @forelse($story->chapters as $chapter)
                @php
                    $chStatus = $chapter->status instanceof \App\Enums\ContentStatus
                        ? $chapter->status->value
                        : (string) $chapter->status;

                    $chBadge = match ($chStatus) {
                        'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                        'rejected'  => 'bg-rose-50 text-rose-700 border-rose-200',
                        default     => 'bg-slate-100 text-slate-600 border-slate-200',
                    };

                    $chStatusLabel = match ($chStatus) {
                        'published' => __('pages/admin/stories.status_published'),
                        'pending'   => __('pages/admin/stories.status_pending'),
                        'rejected'  => __('pages/admin/stories.status_rejected'),
                        default     => __('pages/admin/stories.status_draft'),
                    };
                @endphp

                <article class="p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5 min-w-0">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-bold shrink-0">
                                #{{ $chapter->chapter_number }}
                            </span>
                            <h3 dir="{{ $storyDir }}" class="text-base font-bold text-slate-900 break-words">
                                {{ $chapter->title }}
                            </h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border shrink-0 {{ $chBadge }}">
                                {{ $chStatusLabel }}
                            </span>
                        </div>

                        @if($chStatus !== 'published')
                            <form action="{{ route('admin.stories.chapters.approve', [$story, $chapter]) }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold transition cursor-pointer">
                                    {{ __('pages/admin/stories.approve_chapter') }}
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($chapter->rejection_reason)
                        <div class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs text-rose-700">
                            <span class="font-bold">{{ __('pages/admin/stories.chapter_rejection_reason') }}</span> {{ $chapter->rejection_reason }}
                        </div>
                    @endif

                    <details class="group bg-slate-50 rounded-xl border border-slate-200">
                        <summary class="px-4 py-2.5 text-xs font-semibold text-slate-700 cursor-pointer select-none list-none flex items-center justify-between">
                            <span>{{ __('pages/admin/stories.read_chapter_content') }}</span>
                            <span class="text-slate-400 group-open:rotate-180 transition-transform">&#9662;</span>
                        </summary>
                        <div dir="{{ $storyDir }}"
                             class="px-4 py-4 border-t border-slate-200 bg-white rounded-b-xl text-sm text-slate-700 leading-7 whitespace-pre-line max-h-96 overflow-y-auto">
                            {{ $chapter->content }}
                        </div>
                    </details>

                    <form action="{{ route('admin.stories.chapters.reject', [$story, $chapter]) }}" method="POST"
                          class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        @csrf
                        <input type="text" name="rejection_reason" required minlength="5"
                               placeholder="{{ __('pages/admin/stories.reject_chapter_placeholder', ['number' => $chapter->chapter_number]) }}"
                               class="flex-1 rounded-xl border border-slate-300 text-xs py-2.5 px-3.5 text-slate-800 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/15 focus:outline-none">
                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition cursor-pointer shrink-0">
                            {{ __('pages/admin/stories.reject_chapter') }}
                        </button>
                    </form>
                </article>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">
                    {{ __('pages/admin/stories.no_chapters_yet') }}
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection