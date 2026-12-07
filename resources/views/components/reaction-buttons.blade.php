@props([
    'model',
    'type' => 'article',
    'endpoint' => null,
])

@php
    $modelId = $model->id;
    $targetUrl = $endpoint ?? route('reactions.toggle');

    $likesCount = $model->relationLoaded('reactions')
        ? $model->reactions->where('type', 'like')->count()
        : $model->reactions()->where('type', 'like')->count();

    $dislikesCount = $model->relationLoaded('reactions')
        ? $model->reactions->where('type', 'dislike')->count()
        : $model->reactions()->where('type', 'dislike')->count();

    $hasLiked = false;
    $hasDisliked = false;

    if (auth()->check()) {
        $userReaction = $model->relationLoaded('reactions')
            ? $model->reactions->firstWhere('user_id', auth()->id())
            : $model->reactions()->where('user_id', auth()->id())->first();

        $hasLiked = $userReaction && $userReaction->type === 'like';
        $hasDisliked = $userReaction && $userReaction->type === 'dislike';
    }

    $loginUrl = route('login');
@endphp

<div class="flex items-center bg-slate-900/80 rounded-xl p-1 border border-slate-800"
     data-reaction-box="{{ $type }}-{{ $modelId }}">
    @auth
        <button type="button"
                id="{{ $type }}-like-{{ $modelId }}"
                onclick="toggleReaction('{{ $type }}', 'like', {{ $modelId }}, '{{ $targetUrl }}')"
                data-active="{{ $hasLiked ? 'true' : 'false' }}"
                title="{{ __('Like') }}"
                class="flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg transition duration-200 border cursor-pointer
                {{ $hasLiked
                    ? 'bg-emerald-950/80 text-emerald-400 border-emerald-800/60'
                    : 'border-transparent text-gray-300 hover:text-emerald-400 hover:bg-slate-700/60'
                }}">
            <x-heroicon-o-hand-thumb-up id="{{ $type }}-like-icon-outline-{{ $modelId }}"
                                     class="w-5 h-5 {{ $hasLiked ? 'hidden' : '' }}" />
            <x-heroicon-s-hand-thumb-up id="{{ $type }}-like-icon-solid-{{ $modelId }}"
                                     class="w-5 h-5 {{ $hasLiked ? '' : 'hidden' }}" />
            <span id="{{ $type }}-like-count-{{ $modelId }}" class="font-mono">({{ $likesCount }})</span>
        </button>

        <span class="text-slate-600 px-1">|</span>

        <button type="button"
                id="{{ $type }}-dislike-{{ $modelId }}"
                onclick="toggleReaction('{{ $type }}', 'dislike', {{ $modelId }}, '{{ $targetUrl }}')"
                data-active="{{ $hasDisliked ? 'true' : 'false' }}"
                title="{{ __('Dislike') }}"
                class="flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg transition duration-200 border cursor-pointer
                {{ $hasDisliked
                    ? 'bg-rose-950/80 text-rose-400 border-rose-800/60'
                    : 'border-transparent text-gray-300 hover:text-rose-400 hover:bg-slate-700/60'
                }}">
            <x-heroicon-o-hand-thumb-down id="{{ $type }}-dislike-icon-outline-{{ $modelId }}"
                                       class="w-5 h-5 {{ $hasDisliked ? 'hidden' : '' }}" />
            <x-heroicon-s-hand-thumb-down id="{{ $type }}-dislike-icon-solid-{{ $modelId }}"
                                       class="w-5 h-5 {{ $hasDisliked ? '' : 'hidden' }}" />
            <span id="{{ $type }}-dislike-count-{{ $modelId }}" class="font-mono">({{ $dislikesCount }})</span>
        </button>
    @else
        <a href="{{ $loginUrl }}"
           title="{{ __('Log in to like') }}"
           class="flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-400 hover:text-emerald-400 hover:bg-slate-800/70 rounded-lg border border-transparent transition duration-200">
            <x-heroicon-o-hand-thumb-up class="w-5 h-5" />
            <span class="font-mono">({{ $likesCount }})</span>
        </a>

        <span class="text-slate-600 px-1">|</span>

        <a href="{{ $loginUrl }}"
           title="{{ __('Log in to dislike') }}"
           class="flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-400 hover:text-rose-400 hover:bg-slate-800/70 rounded-lg border border-transparent transition duration-200">
            <x-heroicon-o-hand-thumb-down class="w-5 h-5" />
            <span class="font-mono">({{ $dislikesCount }})</span>
        </a>
    @endauth
</div>