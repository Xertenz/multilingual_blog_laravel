@extends("layouts.admin.master")
@section('title', 'Manage Books & Summaries')

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-7xl">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Manage Books & Summaries</h1>
            <p class="text-xs text-slate-500">Explore, add, and manage book summaries, translations, and affiliate links.</p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-2xs whitespace-nowrap">
            + Add New Book
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white shadow rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 bg-slate-50 whitespace-nowrap">
                        <th class="p-4 whitespace-nowrap">Cover</th>
                        <th class="p-4 whitespace-nowrap">Category & Tags</th>
                        <th class="p-4 whitespace-nowrap">Internal Title</th>
                        <th class="p-4 whitespace-nowrap">Author</th>
                        <th class="p-4 whitespace-nowrap">Status</th>
                        <th class="p-4 whitespace-nowrap">Pages</th>
                        <th class="p-4 whitespace-nowrap">Year</th>
                        <th class="p-4 text-center whitespace-nowrap">Actions</th>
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

                            $statusBadgeClasses = match($bookStatusVal) {
                                'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                default     => 'bg-slate-100 text-slate-600 border-slate-200',
                            };

                            $catName = $book->category?->currentTranslation?->name
                                ?? $book->category?->translations->first()?->name
                                ?? $book->category?->label
                                ?? '[Null]';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="p-4 whitespace-nowrap">
                                @if($book && $book->hasMedia('cover_imgs'))
                                    <img src="{{ $book->getFirstMediaUrl('cover_imgs', 'thumb') }}" alt="Cover" class="w-10 h-14 object-cover rounded-lg border border-slate-200 shadow-2xs shrink-0">
                                @else
                                    <div class="w-10 h-14 bg-slate-100 rounded-lg flex items-center justify-center text-[10px] text-slate-400 font-medium whitespace-nowrap">No Image</div>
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
                            <td class="p-4 font-mono font-semibold text-indigo-600 whitespace-nowrap">
                                {{ $book->label }}
                            </td>
                            <td class="p-4 text-slate-600 whitespace-nowrap">
                                {{ $trans->book_author ?? $book->author->name ?? 'N/A' }}
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border whitespace-nowrap {{ $statusBadgeClasses }}">
                                    {{ ucfirst($bookStatusVal) }}
                                </span>

                                @if(!empty($supportedLocales))
                                    @php
                                        $translationsByLocale = $book->translations->keyBy('locale');
                                    @endphp
                                    <div class="flex items-center gap-1 mt-1.5 whitespace-nowrap">
                                        @foreach($supportedLocales as $localeCode => $localeProps)
                                            @php
                                                $t = $translationsByLocale->get($localeCode);
                                            @endphp
                                            @if($t)
                                                @php
                                                    $tStatus = $t->status instanceof \App\Enums\ContentStatus
                                                        ? $t->status->value
                                                        : (string) $t->status;
                                                    $tColor = match($tStatus) {
                                                        'published' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                                                        'pending'   => 'bg-amber-100 text-amber-800 border border-amber-200',
                                                        default     => 'bg-rose-100 text-rose-700 border border-rose-200',
                                                    };
                                                @endphp
                                                <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold whitespace-nowrap {{ $tColor }}" title="{{ $localeProps['native'] ?? strtoupper($localeCode) }}: {{ ucfirst($tStatus) }}">
                                                    {{ strtoupper($localeCode) }}
                                                </span>
                                            @else
                                                <span class="text-[10px] px-1.5 py-0.5 rounded font-medium bg-slate-50 text-slate-400 border border-dashed border-slate-200 whitespace-nowrap" title="{{ $localeProps['native'] ?? strtoupper($localeCode) }}: Not added yet">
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
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline-block whitespace-nowrap" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-medium rounded-lg transition whitespace-nowrap">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-400 text-sm whitespace-nowrap">
                                No books found yet. Click "+ Add New Book" to get started.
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
                    title: 'Success',
                    text: @json(session('success')),
                });
            @elseif(session('error'))
                window.showToast({
                    icon: 'error',
                    title: 'Error',
                    text: @json(session('error')),
                });
            @elseif(session('warning'))
                window.showToast({
                    icon: 'warning',
                    title: 'Warning',
                    text: @json(session('warning')),
                });
            @elseif(session('info'))
                window.showToast({
                    icon: 'info',
                    title: 'Info',
                    text: @json(session('info')),
                });
            @endif
        }
    });
</script>
@endpush