@extends("layouts.admin.master")
@section('title', __('pages/admin/media_summaries.page_title_index'))

@push('styles')
    @vite(['resources/css/components/article-gallery.css'])
@endpush

@section('content')
    @php
        $canModerate = auth()->user()?->hasRole(['super-admin', 'editor']) ?? false;
    @endphp

    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ __('pages/admin/media_summaries.page_heading_index') }}</h2>
            <p class="text-sm text-slate-500">{{ __('pages/admin/media_summaries.page_subtitle_index') }}</p>
        </div>

        <div class="flex items-center gap-2">
            @hasanyrole('super-admin|editor')
                <a href="{{ route('admin.media-summaries.pending') }}"
                   class="bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-medium text-sm px-3.5 py-2 rounded-lg shadow-2xs whitespace-nowrap">
                    {{ __('pages/admin/media_summaries.pending_summaries') }}
                </a>
                <a href="{{ route('admin.media-summaries.pending-translations') }}"
                   class="bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-200 font-medium text-sm px-3.5 py-2 rounded-lg shadow-2xs whitespace-nowrap">
                    {{ __('pages/admin/media_summaries.pending_translations') }}
                </a>
            @endhasanyrole

            @hasanyrole('super-admin|editor|writer')
                <a href="{{ route('admin.media-summaries.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm flex items-center gap-2 whitespace-nowrap">
                    <span>{{ __('pages/admin/media_summaries.create_media_summary') }}</span>
                </a>
            @endhasanyrole
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_cover') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_internal_title') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_category') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_creator') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_status') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_views') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_translations') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/media_summaries.col_gallery') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/media_summaries.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($summaries as $summary)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="w-14 h-10 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                @if($summary->getFirstMediaUrl('featured_imgs'))
                                    <img src="{{ $summary->getFirstMediaUrl('featured_imgs') }}"
                                         class="w-full h-full object-cover" alt="{{ __('pages/admin/media_summaries.cover_alt') }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-[10px]">{{ __('pages/admin/media_summaries.no_image') }}</div>
                                @endif
                            </div>
                        </td>

                        <td class="py-3.5 px-4 text-slate-600 text-xs whitespace-nowrap">
                            {{ $summary->label ?? __('pages/admin/media_summaries.no_title') }}
                        </td>

                        <td class="py-3.5 px-4 font-medium text-slate-700 whitespace-nowrap">
                            @php
                                $catName = $summary->category?->translations->firstWhere('locale', app()->getLocale())?->name
                                    ?? $summary->category?->translations->first()?->name
                                    ?? $summary->category?->label
                                    ?? __('pages/admin/media_summaries.no_category');
                            @endphp
                            <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs font-semibold border border-slate-200">
                                {{ $catName }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 text-slate-600 text-xs whitespace-nowrap">
                            {{ $summary->author->name ?? __('pages/admin/media_summaries.no_name') }}
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php
                                $statusVal = $summary->status instanceof \App\Enums\ContentStatus
                                    ? $summary->status->value
                                    : (string) $summary->status;
                                $statusLabel = match($statusVal) {
                                    'published' => __('pages/admin/media_summaries.status_published'),
                                    'pending'   => __('pages/admin/media_summaries.status_pending'),
                                    'rejected'  => __('pages/admin/media_summaries.status_rejected'),
                                    default     => __('pages/admin/media_summaries.status_draft'),
                                };
                                $badgeClass = match($statusVal) {
                                    'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'rejected'  => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default     => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                                $dotClass = match($statusVal) {
                                    'published' => 'bg-emerald-500',
                                    'pending'   => 'bg-amber-500',
                                    'rejected'  => 'bg-rose-500',
                                    default     => 'bg-slate-500',
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $badgeClass }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 text-slate-600 font-medium whitespace-nowrap">
                            {{ number_format($summary->views) }}
                        </td>

                        {{-- Translations --}}
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php
                                $translationMap = $summary->translations->keyBy('locale');
                            @endphp
                            <div class="flex items-center gap-1.5 flex-nowrap">
                                @foreach ($supportedLocales as $localeCode => $localeProps)
                                    @php
                                        $existingTrans = $translationMap->get($localeCode);
                                        $canEdit = $canModerate
                                                || ($existingTrans && $existingTrans->user_id === Auth::id());
                                        $canCreate = Auth::user()->hasAnyRole(['super-admin', 'editor', 'writer']);
                                        $langName = $localeProps['name'] ?? $localeProps['native'] ?? strtoupper($localeCode);
                                    @endphp

                                    @if ($existingTrans)
                                        @php
                                            $transStatus = $existingTrans->status instanceof \App\Enums\ContentStatus
                                                ? $existingTrans->status->value
                                                : (string) $existingTrans->status;
                                            $transStatusLabel = match($transStatus) {
                                                'published' => __('pages/admin/media_summaries.status_published'),
                                                'pending'   => __('pages/admin/media_summaries.status_pending'),
                                                'rejected'  => __('pages/admin/media_summaries.status_rejected'),
                                                default     => __('pages/admin/media_summaries.status_draft'),
                                            };
                                            $transBadgeClass = match($transStatus) {
                                                'published' => 'bg-emerald-100 text-emerald-700',
                                                'pending'   => 'bg-amber-100 text-amber-700',
                                                'rejected'  => 'bg-rose-100 text-rose-700',
                                                default     => 'bg-slate-200 text-slate-600',
                                            };
                                        @endphp
                                        <div class="inline-flex items-center bg-slate-50 border border-slate-200 rounded-lg shadow-2xs overflow-hidden shrink-0">
                                            @if ($canEdit)
                                                <a href="{{ route('admin.media-summaries-trans.edit', $existingTrans->id) }}"
                                                   class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-blue-600 hover:text-blue-800 hover:bg-blue-50 transition-colors whitespace-nowrap"
                                                   title="{{ __('pages/admin/media_summaries.edit_translation_title', ['lang' => $langName]) }}">
                                                    <span>{{ strtoupper($localeCode) }}</span>
                                                    <span class="text-[9px] px-1 py-0.5 rounded {{ $transBadgeClass }}">
                                                        {{ $transStatusLabel }}
                                                    </span>
                                                </a>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-slate-400 whitespace-nowrap">
                                                    <span>{{ strtoupper($localeCode) }}</span>
                                                    <span class="text-[9px] px-1 py-0.5 rounded {{ $transBadgeClass }}">
                                                        {{ $transStatusLabel }}
                                                    </span>
                                                </span>
                                            @endif

                                            @if ($canEdit)
                                                <form action="{{ route('admin.media-summaries-trans.destroy', $existingTrans->id) }}"
                                                      method="POST" class="inline-flex border-s border-slate-200 shrink-0"
                                                      onsubmit="return confirm('{{ __('pages/admin/media_summaries.confirm_delete_translation') }}');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="px-1.5 py-1 text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors text-xs font-bold leading-none cursor-pointer">
                                                        &times;
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        @if ($canCreate)
                                            <a href="{{ route('admin.media-summaries-trans.create', $summary->id) }}?locale={{ $localeCode }}"
                                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-red-50 border border-dashed border-red-300 text-red-600 hover:bg-red-100 hover:border-red-400 transition-colors shrink-0 whitespace-nowrap"
                                               title="{{ __('pages/admin/media_summaries.add_translation_title', ['lang' => $langName]) }}">
                                                <span>{{ strtoupper($localeCode) }}</span>
                                                <span class="text-[10px] font-bold">+</span>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs bg-red-50 border border-dashed border-red-200 text-red-300 shrink-0 whitespace-nowrap">
                                                {{ strtoupper($localeCode) }}
                                            </span>
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        </td>

                        {{-- Gallery --}}
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <livewire:admin.content-gallery
                            :model-type="\App\Models\MediaSummary::class"
                            :model-id="$summary->id"
                            :collection="'content_imgs'"
                            :key="'gallery-ms-'.$summary->id" />
                        </td>

                        {{-- Actions --}}
                        <td class="py-3.5 px-4 text-end whitespace-nowrap">
                            @php
                                $canEditSummary = $canModerate || ($summary->user_id === Auth::id());
                                $canDeleteSummary = $canModerate || ($summary->user_id === Auth::id() && $statusVal !== 'published');
                            @endphp
                            <div class="flex items-center justify-end gap-2">
                                @if($canEditSummary)
                                    <a href="{{ route('admin.media-summaries.edit', $summary->id) }}"
                                       class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors">
                                        {{ __('pages/admin/media_summaries.edit_main') }}
                                    </a>
                                @endif

                                @if($canDeleteSummary)
                                    <form action="{{ route('admin.media-summaries.destroy', $summary->id) }}"
                                          method="POST" class="inline"
                                          onsubmit="return confirm('{{ __('pages/admin/media_summaries.confirm_delete_media_summary') }}');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                            {{ __('pages/admin/media_summaries.delete') }}
                                        </button>
                                    </form>
                                @elseif(!$canEditSummary)
                                    <span class="text-slate-400 italic text-xs">{{ __('pages/admin/media_summaries.translations_only') }}</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $summaries->links() }}</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.showToast === 'function') {
            @if(session('success'))
                window.showToast({
                    icon: 'success',
                    title: @json(__('pages/admin/media_summaries.toast_success')),
                    text: @json(session('success')),
                });
            @elseif(session('error'))
                window.showToast({
                    icon: 'error',
                    title: @json(__('pages/admin/media_summaries.toast_error')),
                    text: @json(session('error')),
                });
            @elseif($errors->any())
                window.showToast({
                    icon: 'error',
                    title: @json(__('pages/admin/media_summaries.toast_validation_error')),
                    text: @json($errors->first()),
                });
            @endif
        }
    });
</script>
@endpush