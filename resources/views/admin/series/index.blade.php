@extends('layouts.admin.master')

@section('title', 'Series')

@section('content')
    {{-- Header Actions --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Series Management</h2>
            <p class="text-sm text-slate-500">Manage and organize your content series</p>
        </div>
        <a href="{{ route('admin.series.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all flex items-center gap-2 whitespace-nowrap">
            <span>+ Create Series</span>
        </a>
    </div>

    {{-- Series Table Container --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                        <th class="py-3 px-6 whitespace-nowrap">ID</th>
                        <th class="py-3 px-6 whitespace-nowrap">Internal Title</th>
                        <th class="py-3 px-6 whitespace-nowrap">Title</th>
                        <th class="py-3 px-6 whitespace-nowrap">Items Count</th>
                        <th class="py-3 px-6 whitespace-nowrap">Status & Languages</th>
                        <th class="py-3 px-6 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($series as $item)
                        @php
                            $statusVal = $item->status instanceof \App\Enums\ContentStatus
                                ? $item->status->value
                                : (string) ($item->status ?? 'draft');

                            $statusBadgeClasses = match($statusVal) {
                                'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                default     => 'bg-slate-100 text-slate-600 border-slate-200',
                            };

                            $totalItems = ($item->articles_count ?? 0) + ($item->community_cases_count ?? 0);
                            $translationsByLocale = $item->translations->keyBy('locale');
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- ID --}}
                            <td class="py-3.5 px-6 font-mono text-xs text-slate-500 whitespace-nowrap">
                                #{{ $item->id }}
                            </td>

                            {{-- Internal Title --}}
                            <td class="py-3.5 px-6 font-semibold text-slate-800 whitespace-nowrap">
                                <code>{{ $item->label ?? '---' }}</code>
                            </td>

                            {{-- Title --}}
                            <td class="py-3.5 px-6 text-slate-700 font-medium whitespace-nowrap">
                                {{ $item->currentTranslation->title ?? ($item->translations->first()->title ?? 'Untitled') }}
                            </td>

                            {{-- Items Count --}}
                            @php
                                $totalItems = ($item->articles_count ?? 0)
                                    + ($item->community_cases_count ?? 0)
                                    + ($item->books_count ?? 0)
                                    + ($item->games_count ?? 0)
                                    + ($item->media_summaries_count ?? 0);
                            @endphp
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap">
                                    {{ $totalItems }} Items
                                </span>
                            </td>

                            {{-- Status & Languages --}}
                            <td class="py-3.5 px-6 whitespace-nowrap">
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap {{ $statusBadgeClasses }}">
                                        {{ ucfirst($statusVal) }}
                                    </span>

                                    @if(!empty($supportedLocales))
                                        <div class="flex items-center gap-1 whitespace-nowrap">
                                            @foreach($supportedLocales as $localeCode => $localeProps)
                                                @if($translationsByLocale->has($localeCode))
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200 whitespace-nowrap"
                                                          title="{{ $localeProps['native'] ?? strtoupper($localeCode) }}: Added">
                                                        {{ strtoupper($localeCode) }}
                                                    </span>
                                                @else
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-medium bg-slate-50 text-slate-400 border border-dashed border-slate-200 whitespace-nowrap"
                                                          title="{{ $localeProps['native'] ?? strtoupper($localeCode) }}: Not added">
                                                        {{ strtoupper($localeCode) }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2 whitespace-nowrap">
                                    <a href="{{ route('admin.series.edit', $item->id) }}"
                                       class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors whitespace-nowrap">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.series.destroy', $item->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this series?');" class="inline whitespace-nowrap">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 whitespace-nowrap">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-3xl mb-2">📚</span>
                                    <p class="text-sm font-medium text-slate-600">No series found.</p>
                                    <a href="{{ route('admin.series.create') }}" class="text-blue-600 hover:underline text-xs font-medium mt-1">
                                        Create your first series &rarr;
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
            if(@json(session('success'))) {
                const successMsg = @json(session('success'));
                if (typeof showToast === 'function') {
                    showToast('success', successMsg);
                }
            }
        });
    </script>
@endpush