@extends('layouts.main')

@section('title', __('pages/stories/create.title'))

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('member.stories.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white">
            &larr; {{ __('pages/stories/create.back_to_my_stories') }}
        </a>
        <h1 class="text-2xl font-bold text-white mt-2">{{ __('pages/stories/create.heading') }}</h1>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-rose-700/60 bg-rose-950/50 px-4 py-3 text-sm text-rose-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('member.stories.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-[#0f1526] border border-slate-800 rounded-xl p-6 space-y-5">
        @csrf

        <div>
            <label for="title" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/create.label_title') }}</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                   class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:border-red-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="type" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/create.label_type') }}</label>
                <select id="type" name="type" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2.5 text-sm text-white">
                    <option value="short_story" @selected(old('type') === 'short_story')>{{ __('pages/stories/create.short_story') }}</option>
                    <option value="novel" @selected(old('type') === 'novel')>{{ __('pages/stories/create.novel') }}</option>
                </select>
            </div>

            <div>
                <label for="locale" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/create.label_locale') }}</label>
                <select id="locale" name="locale" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2.5 text-sm text-white">
                    @foreach($locales as $code => $properties)
                        <option value="{{ $code }}" @selected(old('locale', app()->getLocale()) === $code)>
                            {{ $properties['native'] ?? strtoupper($code) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/create.label_category') }}</label>
                <select id="category_id" name="category_id" class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2.5 text-sm text-white">
                    <option value="">{{ __('pages/stories/create.select_category') }}</option>
                    @foreach($categories as $category)
                        @php
                            $catName = $category->currentTranslation?->name
                                ?? $category->translations->firstWhere('locale', app()->getLocale())?->name
                                ?? $category->label;
                        @endphp
                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                            {{ $catName }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="synopsis" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/create.label_synopsis') }}</label>
            <textarea id="synopsis" name="synopsis" rows="5"
                      class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:border-red-500 focus:outline-none">{{ old('synopsis') }}</textarea>
        </div>

        @if(isset($tags) && $tags->isNotEmpty())
            <div>
                <span class="block text-xs font-semibold uppercase text-slate-300 mb-2">
                    {{ __('pages/stories/create.label_tags') }} <span class="text-slate-500 font-normal normal-case">{{ __('pages/stories/create.tags_limit') }}</span>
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
                                   @checked(in_array($tag->id, old('tags', [])))
                                   class="rounded border-slate-600 text-red-600 focus:ring-0">
                            <span>{{ $tagName }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
            <div>
                <label for="cover_image" class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">{{ __('pages/stories/create.label_cover') }}</label>
                <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-300 mt-4 sm:mt-6 cursor-pointer">
                <input type="checkbox" name="is_completed" value="1" @checked(old('is_completed'))
                       class="rounded border-slate-600 text-red-600 focus:ring-0">
                <span>{{ __('pages/stories/create.mark_completed') }}</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
            <button type="submit" name="action" value="draft"
                    class="px-4 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white">
                {{ __('pages/stories/create.save_draft') }}
            </button>
            <button type="submit" name="action" value="submit"
                    class="px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-sm font-semibold text-white">
                {{ __('pages/stories/create.save_submit') }}
            </button>
        </div>
    </form>
</div>
@endsection