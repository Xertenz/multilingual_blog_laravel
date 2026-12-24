@extends("layouts.admin.master")
@section('title', __('pages/admin/books.page_title_index'))

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-7xl">

    <!-- Header -->
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('pages/admin/books.page_title_index') }}</h1>
            <p class="text-xs text-slate-500">{{ __('pages/admin/books.page_subtitle_index') }}</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.books.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-2xs whitespace-nowrap">
                {{ __('pages/admin/books.add_new_book_short') }}
            </a>
            @hasanyrole('super-admin|editor')
                <a href="{{ route('admin.books.pending') }}"
                class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold px-4 py-2 rounded-lg transition whitespace-nowrap">
                    Pending Books
                </a>
                <a href="{{ route('admin.books-trans.pending') }}"
                class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold px-4 py-2 rounded-lg transition whitespace-nowrap">
                    Pending Translations
                </a>
            @endhasanyrole
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 bg-slate-50 whitespace-nowrap">
                        <th class="p-4 text-start whitespace-nowrap">{{ __('pages/admin/books.cover') }}</th>
                        <th class="p-4 text-start whitespace-nowrap">{{ __('pages/admin/books.category_and_tags') }}</th>
                        <th class="p-4 text-start whitespace-nowrap">{{ __('pages/admin/books.internal_title') }}</th>
                        <th class="p-4 text-start whitespace-nowrap">{{ __('pages/admin/books.author') }}</th>
                        <th class="p-4 text-start whitespace-nowrap">{{ __('pages/admin/books.status') }}</th>
                        <th class="p-4 text-start whitespace-nowrap">{{ __('pages/admin/books.pages') }}</th>
                        <th class="p-4 text-start whitespace-nowrap">{{ __('pages/admin/books.year') }}</th>
                        <th class="p-4 text-center whitespace-nowrap">{{ __('pages/admin/books.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($books as $book)
                        @php
                            $trans = $book->translate(app()->getLocale());
                            if (!$trans) {
                                $trans = $book->translations->first();
                            }

                            $bookStatusVal = $book->status instanceof \App\Enums\ContentStatus
                                ? $book->status->value
                                : (string) ($book->status ?? 'draft');

                            $bookStatusLabel = match($bookStatusVal) {
                                'published' => __('pages/admin/books.status_published'),
                                'pending'   => __('pages/admin/books.status_pending'),
                                'rejected'  => __('pages/admin/books.status_rejected'),
                                default     => __('pages/admin/books.status_draft'),
                            };

                            $statusBadgeClasses = match($bookStatusVal) {
                                'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                'rejected'  => 'bg-rose-50 text-rose-700 border-rose-200',
                                default     => 'bg-slate-100 text-slate-600 border-slate-200',
                            };

                            $catName = $book->category?->currentTranslation?->name
                                ?? $book->category?->translations->first()?->name
                                ?? $book->category?->label
                                ?? __('pages/admin/books.no_category');
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="p-4 whitespace-nowrap">
                                @if($book && $book->hasMedia('cover_imgs'))
                                    <img src="{{ $book->getFirstMediaUrl('cover_imgs', 'thumb') }}" alt="{{ __('pages/admin/books.cover') }}" class="w-10 h-14 object-cover rounded-lg border border-slate-200 shadow-2xs shrink-0">
                                @else
                                    <div class="w-10 h-14 bg-slate-100 rounded-lg flex items-center justify-center text-[10px] text-slate-400 font-medium whitespace-nowrap">{{ __('pages/admin/books.no_image') }}</div>
                                @endif
                            </td>
                            <td class="p-4 whitespace-nowrap space-y-1">
                                <div>
                                    <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-md text-[11px] font-semibold border border-indigo-200">
                                        {{ $catName }}
                                    </span>
                                </div>
                                @if($book->tags->isNotEmpty())
                                    <div class="flex flex-wrap gap-1 pt-0.5 max-w-[200px]">
                                        @foreach($book->tags as $tag)
                                            @php
                                                $tagName = $tag->currentTranslation?->name
                                                    ?? $tag->translations->first()?->name
                                                    ?? $tag->label;
                                            @endphp
                                            <span class="bg-emerald-50 text-emerald-700 px-1.5 py-0.5 rounded text-[10px] border border-emerald-200">
                                                #{{ $tagName }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="p-4 font-semibold text-indigo-600 whitespace-nowrap">
                                {{ $book->label }}
                            </td>
                            <td class="p-4 text-slate-600 whitespace-nowrap">
                                {{ $trans->book_author ?? $book->author->name ?? __('pages/admin/books.not_available') }}
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border whitespace-nowrap {{ $statusBadgeClasses }}">
                                    {{ $bookStatusLabel }}
                                </span>

                                @if(!empty($supportedLocales))
                                    @php
                                        $translationsByLocale = $book->translations->keyBy('locale');
                                    @endphp
                                    <div class="flex items-center gap-1 mt-1.5 whitespace-nowrap">
                                        @foreach($supportedLocales as $localeCode => $localeProps)
                                            @php
                                                $t = $translationsByLocale->get($localeCode);
                                                $langNative = $localeProps['native'] ?? strtoupper($localeCode);
                                            @endphp
                                            @if($t)
                                                @php
                                                    $tStatus = $t->status instanceof \App\Enums\ContentStatus
                                                        ? $t->status->value
                                                        : (string) $t->status;
                                                    $tStatusLabel = match($tStatus) {
                                                        'published' => __('pages/admin/books.status_published'),
                                                        'pending'   => __('pages/admin/books.status_pending'),
                                                        'rejected'  => __('pages/admin/books.status_rejected'),
                                                        default     => __('pages/admin/books.status_draft'),
                                                    };
                                                    $tColor = match($tStatus) {
                                                        'published' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                                                        'pending'   => 'bg-amber-100 text-amber-800 border border-amber-200',
                                                        'rejected'  => 'bg-rose-100 text-rose-700 border border-rose-200',
                                                        default     => 'bg-slate-100 text-slate-600 border border-slate-200',
                                                    };
                                                @endphp
                                                <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold whitespace-nowrap {{ $tColor }}" title="{{ __('pages/admin/books.translation_status_tooltip', ['lang' => $langNative, 'status' => $tStatusLabel]) }}">
                                                    {{ strtoupper($localeCode) }}
                                                </span>
                                            @else
                                                <span class="text-[10px] px-1.5 py-0.5 rounded font-medium bg-slate-50 text-slate-400 border border-dashed border-slate-200 whitespace-nowrap" title="{{ __('pages/admin/books.translation_not_added_tooltip', ['lang' => $langNative]) }}">
                                                    {{ strtoupper($localeCode) }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="p-4 text-slate-500 whitespace-nowrap">
                                {{ $book->pages_count ?? '-' }}
                            </td>
                            <td class="p-4 text-slate-500 whitespace-nowrap">
                                {{ $book->published_year ?? '-' }}
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-2 whitespace-nowrap">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="inline-block px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition whitespace-nowrap">
                                        {{ __('pages/admin/books.edit') }}
                                    </a>
                                    @hasanyrole('super-admin|editor')
                                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline-block whitespace-nowrap" onsubmit="return confirm('{{ __('pages/admin/books.confirm_delete_book') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-medium rounded-lg transition whitespace-nowrap cursor-pointer">
                                                {{ __('pages/admin/books.delete') }}
                                            </button>
                                        </form>
                                    @endhasanyrole
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-400 text-sm whitespace-nowrap">
                                {{ __('pages/admin/books.no_books_found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($books->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $books->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.showToast === 'function') {
            @if(session('success'))
                window.showToast({
                    icon: 'success',
                    title: @json(__('pages/admin/books.toast_success')),
                    text: @json(session('success')),
                });
            @elseif(session('error'))
                window.showToast({
                    icon: 'error',
                    title: @json(__('pages/admin/books.toast_error')),
                    text: @json(session('error')),
                });
            @elseif(session('warning'))
                window.showToast({
                    icon: 'warning',
                    title: @json(__('pages/admin/books.toast_warning')),
                    text: @json(session('warning')),
                });
            @elseif(session('info'))
                window.showToast({
                    icon: 'info',
                    title: @json(__('pages/admin/books.toast_info')),
                    text: @json(session('info')),
                });
            @endif
        }
    });
</script>
@endpush