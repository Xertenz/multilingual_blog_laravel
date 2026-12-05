<div class="my-6 rounded-xl border border-slate-800 bg-[#0f1526] overflow-hidden shadow-lg"
     data-inline-location-map
     data-map-id="{{ $mapDomId }}"
     data-lat="{{ (float) $location->latitude }}"
     data-lng="{{ (float) $location->longitude }}"
     data-title="{{ e($title) }}">

    <div class="px-4 py-2.5 bg-slate-900/90 border-b border-slate-800 flex items-center justify-between gap-2">
        <div class="flex items-center gap-2 min-w-0">
            <span>📍</span>
            <span class="text-xs font-bold text-white truncate">{{ $title }}</span>
        </div>
        <span class="text-[10px] font-mono text-slate-400 shrink-0">
            {{ number_format((float) $location->latitude, 4) }}, {{ number_format((float) $location->longitude, 4) }}
        </span>
    </div>

    <div class="p-[2px] bg-red-600/80">
        <div id="{{ $mapDomId }}" class="inline-location-canvas w-full h-72 bg-[#1e293b] rounded-lg overflow-hidden"></div>
    </div>

    @if(!empty($description))
        <div class="px-4 py-2.5 text-xs text-gray-300 border-t border-slate-800/80 leading-relaxed">
            {!! nl2br(e($description)) !!}
        </div>
    @endif
</div>

@push('styles')
<style>
    .article-body h1,
    .article-body h2,
    .article-body h3,
    .article-body h4,
    .article-body h5,
    .article-body h6 {
        text-transform: capitalize;
    }

    [data-inline-location-map] .inline-location-canvas {
        position: relative;
        z-index: 10 !important;
        background-color: #1e293b !important;
        touch-action: none;
    }
    [data-inline-location-map] .leaflet-pane {
        z-index: 10 !important;
    }
    [data-inline-location-map] .leaflet-top,
    [data-inline-location-map] .leaflet-bottom {
        z-index: 20 !important;
    }
    [data-inline-location-map] .leaflet-tile-pane {
        filter: brightness(0.6) invert(1) contrast(3) hue-rotate(200deg) saturate(0.3) brightness(0.7);
    }
    [data-inline-location-map] .leaflet-marker-icon,
    [data-inline-location-map] .leaflet-popup {
        filter: invert(1) hue-rotate(200deg) saturate(3);
    }
    [data-inline-location-map] .leaflet-control-attribution.leaflet-control {
        display: none;
    }

    [data-inline-location-map] img {
        border: 0;
    }
    [data-inline-location-map] a {
    color: none !important;
    text-decoration: none !important;
}
</style>
@endpush