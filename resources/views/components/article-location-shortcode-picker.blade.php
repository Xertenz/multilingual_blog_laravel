@props([
    'article',
    'editorSelector' => '#description',
])

@php
    $locations = $article?->locations()->with('translations')->get() ?? collect();
    $currentLocale = app()->getLocale();
@endphp

<div class="mb-3 bg-slate-50 border border-slate-200 rounded-xl p-3">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
        <div class="flex items-center gap-1.5">
            <span class="text-sm">📍</span>
            <span class="text-xs font-bold text-slate-700">Insert Location Map Shortcode</span>
        </div>

        @if($article)
            <a href="{{ route('admin.locations.index', ['article_id' => $article->id]) }}"
               target="_blank"
               class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800">
                + Manage Locations &nearr;
            </a>
        @endif
    </div>

    @if($locations->isNotEmpty())
        <div class="flex flex-col sm:flex-row gap-2">
            <select id="locationShortcodeSelect"
                    class="input-field !py-1.5 !text-xs bg-white cursor-pointer flex-1">
                <option value="">— Select a location to insert its map —</option>
                @foreach($locations as $loc)
                    @php
                        $locTrans = $loc->translations->firstWhere('locale', $currentLocale)
                            ?? $loc->translations->first();
                        $locTitle = $locTrans?->title ?: "Location #{$loc->id}";
                    @endphp
                    <option value="[location:{{ $loc->id }}]">
                        {{ $locTitle }} — [location:{{ $loc->id }}] ({{ number_format((float) $loc->latitude, 4) }}, {{ number_format((float) $loc->longitude, 4) }})
                    </option>
                @endforeach
            </select>

            <button type="button"
                    id="insertLocationShortcodeBtn"
                    class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition shrink-0 cursor-pointer">
                + Insert Shortcode
            </button>
        </div>
        <p class="text-[11px] text-slate-500 mt-1.5">
            Place the cursor where you want the map to appear in the article, then select a location and click <strong>Insert Shortcode</strong>.
        </p>
    @else
        <p class="text-xs text-slate-500">
            No locations assigned to this article yet.
            @if($article)
                <a href="{{ route('admin.locations.index', ['article_id' => $article->id]) }}"
                   target="_blank"
                   class="text-indigo-600 font-semibold hover:underline">
                    Add locations first
                </a>.
            @endif
        </p>
    @endif
</div>

@once
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectEl = document.getElementById('locationShortcodeSelect');
        const insertBtn = document.getElementById('insertLocationShortcodeBtn');

        if (!selectEl || !insertBtn) return;

        insertBtn.addEventListener('click', function () {
            const shortcode = selectEl.value;
            if (!shortcode) return;

            const editor = (typeof tinymce !== 'undefined')
                ? (tinymce.get('description') || tinymce.activeEditor)
                : null;

            if (editor && !editor.isHidden()) {
                editor.focus();
                editor.insertContent(`<p>${shortcode}</p>`);
            } else {
                const textarea = document.querySelector(@json($editorSelector));
                if (textarea) {
                    const start = textarea.selectionStart ?? textarea.value.length;
                    const end = textarea.selectionEnd ?? textarea.value.length;
                    textarea.value = textarea.value.substring(0, start) + `\n${shortcode}\n` + textarea.value.substring(end);
                    textarea.focus();
                }
            }

            selectEl.value = '';

            if (typeof window.showToast === 'function') {
                window.showToast({
                    icon: 'success',
                    title: 'Inserted',
                    text: `${shortcode} inserted into content.`,
                });
            }
        });
    });
</script>
@endpush
@endonce