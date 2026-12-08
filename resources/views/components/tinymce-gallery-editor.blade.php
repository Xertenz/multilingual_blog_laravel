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
    @vite(['resources/js/components/tinymce-gallery-editor.js'])
@endonce

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const options = {
            selector: @json($selector),
            images: @json($normalizedImages),
            modalTitle: @json($modalTitle),
            defaultAlt: @json($defaultAlt),
            captionPlaceholder: @json($captionPlaceholder),
            wrapperClass: @json($wrapperClass),
        };

        const runInit = () => {
            if (typeof window.initTinyMceWithGallery === 'function') {
                window.initTinyMceWithGallery(options);
                return true;
            }
            return false;
        };

        if (!runInit()) {
            let attempts = 0;
            const timer = setInterval(() => {
                attempts++;
                if (runInit() || attempts >= 40) {
                    clearInterval(timer);
                }
            }, 50);
        }
    });
</script>