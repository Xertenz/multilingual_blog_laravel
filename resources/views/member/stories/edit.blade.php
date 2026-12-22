@extends('layouts.main')

@section('title', __('pages/stories/edit.title'))

@section('content')
@php
    $isLockedShortStory = $story->type === 'short_story'
        && (bool) $story->is_completed
        && $story->chapters->count() === 0;
@endphp

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('member.stories.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white">
                &larr; {{ __('pages/stories/edit.back_to_my_stories') }}
            </a>
            <h1 class="text-2xl font-bold text-white mt-2">{{ __('pages/stories/edit.heading', ['title' => $story->title]) }}</h1>
        </div>

        @unless($isLockedShortStory)
            <a href="{{ route('member.stories.chapters.index', $story) }}"
               class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white">
                {{ __('pages/stories/edit.manage_chapters', ['count' => $story->chapters->count()]) }}
            </a>
        @endunless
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

    @if($story->rejection_reason)
        <div class="mb-4 rounded-lg border border-rose-700/60 bg-rose-950/50 px-4 py-3 text-sm text-rose-200">
            <strong>{{ __('pages/stories/edit.rejection_reason') }}</strong> {{ $story->rejection_reason }}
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

    <form action="{{ route('member.stories.update', $story) }}" method="POST" enctype="multipart/form-data"
          class="bg-[#0f1526] border border-slate-800 rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/edit.label_title') }}</label>
            <input type="text" id="title" name="title" value="{{ old('title', $story->title) }}" required
                   class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3.5 py-2.5 text-sm text-white">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="type" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/edit.label_type') }}</label>
                <select id="type" name="type" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2.5 text-sm text-white">
                    <option value="short_story" @selected(old('type', $story->type) === 'short_story')>{{ __('pages/stories/edit.short_story') }}</option>
                    <option value="novel" @selected(old('type', $story->type) === 'novel')>{{ __('pages/stories/edit.novel') }}</option>
                </select>
            </div>

            <div>
                <label for="locale" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/edit.label_locale') }}</label>
                <select id="locale" name="locale" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2.5 text-sm text-white">
                    @foreach($locales as $code => $properties)
                        <option value="{{ $code }}" @selected(old('locale', $story->locale) === $code)>
                            {{ $properties['native'] ?? strtoupper($code) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/edit.label_category') }}</label>
                <select id="category_id" name="category_id" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2.5 text-sm text-white">
                    <option value="">{{ __('pages/stories/edit.select_category') }}</option>
                    @foreach($categories as $category)
                        @php
                            $catName = $category->currentTranslation?->name
                                ?? $category->translations->firstWhere('locale', app()->getLocale())?->name
                                ?? $category->label;
                        @endphp
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $story->category_id) === (string) $category->id)>
                            {{ $catName }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="synopsis" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/edit.label_synopsis') }}</label>
            <textarea id="synopsis" name="synopsis" rows="5"
                      class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3.5 py-2.5 text-sm text-white">{{ old('synopsis', $story->synopsis) }}</textarea>
        </div>

        @if(isset($tags) && $tags->isNotEmpty())
            @php $selectedTags = old('tags', $story->tags->pluck('id')->all()); @endphp
            <div>
                <span class="block text-xs font-semibold uppercase text-slate-300 mb-2">
                    {{ __('pages/stories/edit.label_tags') }} <span class="text-slate-500 font-normal normal-case">{{ __('pages/stories/edit.tags_limit') }}</span>
                </span>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        @php
                            $tagName = $tag->currentTranslation?->name
                                ?? $tag->translations->firstWhere('locale', app()->getLocale())?->name
                                ?? $tag->label;
                        @endphp
                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200 cursor-pointer">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                   @checked(in_array($tag->id, $selectedTags))
                                   class="rounded border-slate-600 text-red-600 focus:ring-0">
                            <span>{{ $tagName }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
            <div>
                <label for="cover_image" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/edit.label_cover') }}</label>
                @if($story->hasMedia('cover_imgs'))
                    <img src="{{ $story->getFirstMediaUrl('cover_imgs') }}" alt="{{ $story->title }}"
                         class="w-24 h-32 object-cover rounded-lg border border-slate-700 mb-2">
                @endif
                <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-slate-200">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-300 mt-4 sm:mt-6 cursor-pointer">
                <input type="checkbox" name="is_completed" value="1" @checked(old('is_completed', $story->is_completed))
                       class="rounded border-slate-600 text-red-600 focus:ring-0">
                <span>{{ __('pages/stories/edit.mark_completed') }}</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
            <button type="submit" name="action" value="keep"
                    class="px-4 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white">
                {{ __('pages/stories/edit.save_changes') }}
            </button>
            <button type="submit" name="action" value="submit"
                    class="px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-sm font-semibold text-white">
                {{ __('pages/stories/edit.save_submit') }}
            </button>
        </div>
    </form>
</div>
@endsection