@php
    $pageIsRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

@extends('layouts.admin.master')

@section('title', __('pages/admin/series.index_title'))

@section('content')
    {{-- Header Actions --}}
    <div class="flex justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ __('pages/admin/series.index_heading') }}</h2>
            <p class="text-sm text-slate-500">{{ __('pages/admin/series.index_subtitle') }}</p>
        </div>
        <a href="{{ route('admin.series.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all flex items-center gap-2 whitespace-nowrap">
            <span>{{ __('pages/admin/series.create_series_btn') }}</span>
        </a>
    </div>

    {{-- Series Table Container --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                        <th class="py-3 px-6 text-start whitespace-nowrap">{{ __('pages/admin/series.col_id') }}</th>
                        <th class="py-3 px-6 text-start whitespace-nowrap">{{ __('pages/admin/series.col_internal_title') }}</th>
                        <th class="py-3 px-6 text-start whitespace-nowrap">{{ __('pages/admin/series.col_title') }}</th>
                        <th class="py-3 px-6 text-start whitespace-nowrap">{{ __('pages/admin/series.col_items_count') }}</th>
                        <th class="py-3 px-6 text-start whitespace-nowrap">{{ __('pages/admin/series.col_status_languages') }}</th>
                        <th class="py-3 px-6 text-end whitespace-nowrap">{{ __('pages/admin/series.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($series as $item)
                        @php
                            $statusEnum = $item->status instanceof \App\Enums\ContentStatus
                                ? $item->status
                                : \App\Enums\ContentStatus::tryFrom((string) ($item->status ?? 'draft'));

                            $statusVal = $statusEnum?->value ?? (string) ($item->status ?? 'draft');
                            $statusText = $statusEnum && method_exists($statusEnum, 'label')
                                ? $statusEnum->label()
                                : ucfirst($statusVal);

                            $statusBadgeClasses = match($statusVal) {
                                'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                default     => 'bg-slate-100 text-slate-600 border-slate-200',
                            };

                            $totalItems = ($item->articles_count ?? 0)
                                + ($item->community_cases_count ?? 0)
                                + ($item->books_count ?? 0)
                                + ($item->games_count ?? 0)
                                + ($item->media_summaries_count ?? 0);

                            $translationsByLocale = $item->translations->keyBy('locale');
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- ID --}}
                            <td class="py-3.5 px-6 text-xs text-slate-500 whitespace-nowrap">
                                #{{ $item->id }}
                            </td>

                            {{-- Internal Title --}}
                            <td class="py-3.5 px-6 font-semibold text-slate-800 whitespace-nowrap">
                                <code dir="ltr">{{ $item->label ?? '---' }}</code>
                            </td>

                            {{-- Title --}}
                            <td class="py-3.5 px-6 text-slate-700 font-medium whitespace-nowrap">
                                {{ $item->currentTranslation->title ?? ($item->translations->first()->title ?? __('pages/admin/series.untitled_series')) }}
                            </td>

                            {{-- Items Count --}}
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap">
                                    {{ __('pages/admin/series.items_count_badge', ['count' => $totalItems]) }}
                                </span>
                            </td>

                            {{-- Status & Languages --}}
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap {{ $statusBadgeClasses }}">
                                        {{ $statusText }}
                                    </span>

                                    @if(!empty($supportedLocales))
                                        <div class="flex items-center gap-1 whitespace-nowrap">
                                            @foreach($supportedLocales as $localeCode => $localeProps)
                                                @php
                                                    $localeLabel = $localeProps['native'] ?? strtoupper($localeCode);
                                                @endphp
                                                @if($translationsByLocale->has($localeCode))
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200 whitespace-nowrap"
                                                          title="{{ __('pages/admin/series.locale_added_title', ['locale' => $localeLabel]) }}">
                                                        {{ strtoupper($localeCode) }}
                                                    </span>
                                                @else
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-medium bg-slate-50 text-slate-400 border border-dashed border-slate-200 whitespace-nowrap"
                                                          title="{{ __('pages/admin/series.locale_not_added_title', ['locale' => $localeLabel]) }}">
                                                        {{ strtoupper($localeCode) }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="py-3.5 px-6 text-end whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2 whitespace-nowrap">
                                    <a href="{{ route('admin.series.edit', $item->id) }}"
                                       class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors whitespace-nowrap">
                                        {{ __('pages/admin/series.edit_btn') }}
                                    </a>

                                    <form method="POST" action="{{ route('admin.series.destroy', $item->id) }}"
                                          class="inline whitespace-nowrap js-delete-series-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap">
                                            {{ __('pages/admin/series.delete_btn') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 whitespace-nowrap">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-3xl mb-2">&#128218;</span>
                                    <p class="text-sm font-medium text-slate-600">{{ __('pages/admin/series.empty_series_title') }}</p>
                                    <a href="{{ route('admin.series.create') }}" class="text-blue-600 hover:underline text-xs font-medium mt-1">
                                        {{ __('pages/admin/series.create_first_series') }} {!! $pageIsRtl ? '&larr;' : '&rarr;' !!}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $series->links() }}
    </div>
@endsection

@push('scripts')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const confirmDeleteMsg = @json(__('pages/admin/series.confirm_delete_series'));

            document.querySelectorAll('.js-delete-series-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (!window.confirm(confirmDeleteMsg)) {
                        e.preventDefault();
                    }
                });
            });

            if(@json(session('success'))) {
                const successMsg = @json(session('success'));
                if (typeof showToast === 'function') {
                    showToast('success', successMsg);
                }
            }
        });
    </script>
@endpush