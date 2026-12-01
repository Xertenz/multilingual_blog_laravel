@props([
    'selector' => '#description',
    'images' => [],
    'modalTitle' => 'Content Photo Gallery',
    'defaultAlt' => 'Content image',
    'captionPlaceholder' => 'اكتب وصف الصورة هنا...',
    'wrapperClass' => 'content-image-wrapper',
])

@php
    $normalizedImages = collect($images)->map(function ($img) {
        if (is_array($img)) {
            return [
                'id'  => $img['id'] ?? null,
                'src' => $img['src'] ?? ($img['url'] ?? ($img['original_url'] ?? '')),
                'alt' => $img['alt'] ?? null,
            ];
        }

        return [
            'id'  => $img->id ?? null,
            'src' => $img->original_url ?? (method_exists($img, 'getUrl') ? $img->getUrl() : ''),
            'alt' => method_exists($img, 'getCustomProperty') ? $img->getCustomProperty('alt') : null,
        ];
    })->filter(fn ($item) => !empty($item['src']))->values()->all();
@endphp

@once
    <script src="{{ asset('js/tinymce/tinymce.min.js') }}"></script>
@endonce

<script type="module">
    import { initTinyMceWithGallery } from '{{ \Illuminate\Support\Facades\Vite::asset('resources/js/components/tinymce-gallery-editor.js') }}';

    const startEditor = () => {
        initTinyMceWithGallery({
            selector: @json($selector),
            images: @json($normalizedImages),
            modalTitle: @json($modalTitle),
            defaultAlt: @json($defaultAlt),
            captionPlaceholder: @json($captionPlaceholder),
            wrapperClass: @json($wrapperClass),
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startEditor, { once: true });
    } else {
        startEditor();
    }
</script>