@extends('layouts.main')

@section('title', __('pages/stories/chapters.edit_title', ['chapter' => $chapter->title]))

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('member.stories.chapters.index', $story) }}" class="text-xs font-semibold text-slate-400 hover:text-white">
            &larr; {{ __('pages/stories/chapters.back_to_chapters') }}
        </a>
        <h1 class="text-2xl font-bold text-white mt-2">
            {{ __('pages/stories/chapters.edit_heading', ['number' => $chapter->chapter_number, 'story' => $story->title]) }}
        </h1>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-emerald-700/60 bg-emerald-950/50 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if($chapter->rejection_reason)
        <div class="mb-4 rounded-lg border border-rose-700/60 bg-rose-950/50 px-4 py-3 text-sm text-rose-200">
            <strong>{{ __('pages/stories/chapters.rejection_reason_label') }}</strong> {{ $chapter->rejection_reason }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-rose-700/60 bg-rose-950/50 px-4 py-3 text-sm text-rose-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('member.stories.chapters.update', [$story, $chapter]) }}" method="POST"
          class="bg-[#0f1526] border border-slate-800 rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/chapters.label_title') }}</label>
            <input type="text" id="title" name="title" value="{{ old('title', $chapter->title) }}" required
                   class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3.5 py-2.5 text-sm text-white">
        </div>

        <div>
            <label for="content" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/chapters.label_content') }}</label>
            <textarea id="content" name="content" rows="14" required
                      class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3.5 py-2.5 text-sm text-white leading-relaxed">{{ old('content', $chapter->content) }}</textarea>
        </div>

        <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
            <button type="submit" name="action" value="keep"
                    class="px-4 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white">
                {{ __('pages/stories/chapters.save_changes') }}
            </button>
            <button type="submit" name="action" value="submit"
                    class="px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-sm font-semibold text-white">
                {{ __('pages/stories/chapters.save_submit') }}
            </button>
        </div>
    </form>
</div>
@endsection