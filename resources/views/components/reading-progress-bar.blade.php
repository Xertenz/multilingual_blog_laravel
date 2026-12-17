@props([
    'type',
    'model' => null,
    'id' => null,
    'progress' => null,
    'height' => '2px',
])

@php
    $resolvedId = $id ?? $model?->id;

    if (!is_null($progress)) {
        $rawPercent = (int) $progress;
    } elseif (auth()->check() && $model && method_exists($model, 'readingProgressPercentFor')) {
        $rawPercent = (int) $model->readingProgressPercentFor(auth()->id());
    } else {
        $rawPercent = 0;
    }

    $clampedProgress = max(0, min(100, $rawPercent));
    $isCompleted = $clampedProgress >= 100;
@endphp

@if($resolvedId)
    <div {{ $attributes->merge([
            'data-progress-bar' => true,
            'data-progress-type' => $type,
            'data-progress-id' => $resolvedId,
            'data-initial-progress' => $clampedProgress,
            'style' => "width: 100%; height: {$height}; background-color: transparent; overflow: hidden;",
        ]) }}>
        <div data-progress-fill
             style="width: {{ $clampedProgress }}%; height: 100%; background-color: {{ $isCompleted ? '#10b981' : '#ef4444' }}; transition: width 0.3s ease;"></div>
    </div>
@endif