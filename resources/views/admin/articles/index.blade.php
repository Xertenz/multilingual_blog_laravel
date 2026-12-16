@extends("layouts.admin.master")
@section('title', __('pages/admin/articles.articles'))

@push('styles')
    {{-- @vite(['resources/css/components/article-gallery.css']) --}}
@endpush

@section('content')
    {{-- Header Actions --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ __('pages/admin/articles.articles_management') }}</h2>
            <p class="text-sm text-slate-500">{{ __('pages/admin/articles.articles_management_subtitle') }}</p>
        </div>

        @hasanyrole('super-admin|editor')
        <a href="{{ route('admin.articles.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all flex items-center gap-2">
            <span>+ {{ __('pages/admin/articles.create_article_short') }}</span>
        </a>
        @endhasanyrole
    </div>

    {{-- Table Container --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">{{ __('pages/admin/articles.category') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.featured_image') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.internal_title') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.creator') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.status') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.case_status') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.locations_and_timeline') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.views') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.translations') }}</th>
                        <th class="py-3 px-4">{{ __('pages/admin/articles.gallery') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('pages/admin/articles.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($articles as $article)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        {{-- Category --}}
                        <td class="py-3.5 px-4 font-medium text-slate-700 whitespace-nowrap space-y-1">
                            <div>
                                <span class="bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-md text-xs font-semibold border border-indigo-200">
                                    {{ $article->category?->currentTranslation?->name ?? $article->category?->label ?? __('pages/admin/articles.uncategorized') }}
                                </span>
                            </div>
                            @if($article->tags->isNotEmpty())
                                <div class="flex flex-wrap gap-1 pt-0.5">
                                    @foreach($article->tags as $tag)
                                        <span class="bg-emerald-50 text-emerald-700 px-1.5 py-0.5 rounded text-[10px] border border-emerald-200">
                                            #{{ $tag->currentTranslation?->name ?? $tag->label }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>

                        {{-- Featured Image --}}
                        <td class="py-3.5 px-4">
                            @php
                                $featuredMedia = $article->getFirstMedia('featured_imgs');
                            @endphp
                            <div class="w-11 h-12 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                @if($featuredMedia)
                                    <img
                                        src="{{ $featuredMedia->hasGeneratedConversion('thumb') ? $featuredMedia->getUrl('thumb') : $featuredMedia->getUrl() }}"
                                        class="w-full h-full object-cover"
                                        alt="{{ __('pages/admin/articles.featured_image') }}"
                                        loading="lazy"
                                    />
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-[10px]">{{ __('pages/admin/articles.no_image') }}</div>
                                @endif
                            </div>
                        </td>

                        {{-- Internal Title --}}
                        <td class="py-3.5 px-4 text-slate-600 text-xs">
                            {{ $article->label ?? __('pages/admin/articles.no_internal_title') }}
                        </td>

                        {{-- Creator --}}
                        <td class="py-3.5 px-4 text-slate-600 text-xs">
                            {{ $article->author->name ?? __('pages/admin/articles.no_name') }}
                        </td>

                        {{-- Status Badge --}}
                        <td class="py-3.5 px-4">
                            @php
                                $statusVal = $article->status instanceof \BackedEnum ? $article->status->value : (string) ($article->status ?? '');
                                $statusLabel = match($statusVal) {
                                    'published' => __('pages/admin/articles.status_published'),
                                    'pending' => __('pages/admin/articles.status_pending'),
                                    'draft' => __('pages/admin/articles.status_draft'),
                                    default => ucfirst($statusVal),
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border
                                {{ $statusVal === 'published'
                                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                    : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $statusVal === 'published' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>

                        {{-- Case Status Badge --}}
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php
                                $caseStatus = $article->case_status instanceof \App\Enums\CaseStatus
                                    ? $article->case_status
                                    : \App\Enums\CaseStatus::tryFrom((string) $article->case_status);
                            @endphp

                            @if($caseStatus)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $caseStatus->badgeClasses() }}">
                                    {{ $caseStatus->label() }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ $article->case_status ?? '—' }}
                                </span>
                            @endif
                        </td>

                        {{-- Locations & Timeline Quick Links --}}
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('admin.locations.index', ['article_id' => $article->id]) }}"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-colors
                                    {{ $article->locations_count > 0
                                        ? 'bg-indigo-50 text-indigo-700 border-indigo-200 hover:bg-indigo-100'
                                        : 'bg-slate-50 text-slate-500 border-slate-200 hover:bg-slate-100' }}"
                                title="{{ __('pages/admin/articles.manage_locations_title') }}">
                                    <span>📍</span>
                                    <span>{{ $article->locations_count }}</span>
                                </a>

                                <a href="{{ route('admin.timelines.index', ['article_id' => $article->id]) }}"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-colors
                                    {{ $article->timelines_count > 0
                                        ? 'bg-sky-50 text-sky-700 border-sky-200 hover:bg-sky-100'
                                        : 'bg-slate-50 text-slate-500 border-slate-200 hover:bg-slate-100' }}"
                                title="{{ __('pages/admin/articles.manage_timelines_title') }}">
                                    <span>🕒</span>
                                    <span>{{ $article->timelines_count }}</span>
                                </a>
                            </div>
                        </td>

                        {{-- Views --}}
                        <td class="py-3.5 px-4 text-slate-600 font-medium">
                            {{ number_format($article->views) }}
                        </td>

                        {{-- Translations (كل اللغات المدعومة) --}}
                        <td class="py-3.5 px-4">
                            @php
                                $translationMap = $article->translations->keyBy('locale');
                            @endphp

                            <div class="flex items-center gap-1.5 flex-nowrap">
                                @foreach ($supportedLocales as $localeCode => $localeProps)
                                    @php
                                        $existingTrans = $translationMap->get($localeCode);
                                        $canEdit = Auth::user()->hasRole(['super-admin', 'editor'])
                                                || ($existingTrans && $existingTrans->user_id === Auth::id());
                                        $canCreate = Auth::user()->hasAnyRole(['super-admin', 'editor', 'writer']);
                                    @endphp

                                    @if ($existingTrans)
                                        @php
                                            $transStatusVal = $existingTrans->status?->value;
                                            $transStatusLabel = match($transStatusVal) {
                                                'published' => __('pages/admin/articles.status_published'),
                                                'pending' => __('pages/admin/articles.status_pending_short'),
                                                'draft' => __('pages/admin/articles.status_draft'),
                                                default => $transStatusVal,
                                            };
                                        @endphp
                                        <div class="inline-flex items-center bg-slate-50 border border-slate-200 rounded-lg shadow-2xs overflow-hidden shrink-0">
                                            @if ($canEdit)
                                                <a href="{{ route('admin.articles-trans.edit', $existingTrans->id) }}"
                                                class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-blue-600 hover:text-blue-800 hover:bg-blue-50 transition-colors whitespace-nowrap"
                                                title="{{ __('pages/admin/articles.edit_lang_translation', ['lang' => $localeProps['name']]) }}">
                                                    <span class="">{{ strtoupper($localeCode) }}</span>
                                                    <span class="text-[9px] px-1 py-0.5 rounded
                                                        {{ $transStatusVal === 'published' ? 'bg-emerald-100 text-emerald-700' : ($transStatusVal === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                                                        {{ $transStatusLabel }}
                                                    </span>
                                                </a>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-slate-400 whitespace-nowrap"
                                                    title="{{ __('pages/admin/articles.read_only_translation') }}">
                                                    <span class="">{{ strtoupper($localeCode) }}</span>
                                                    <span class="text-[9px] px-1 py-0.5 rounded bg-slate-200 text-slate-600">
                                                        {{ $transStatusLabel }}
                                                    </span>
                                                </span>
                                            @endif

                                            @if ($canEdit)
                                                <form action="{{ route('admin.articles-trans.destroy', $existingTrans->id) }}"
                                                    method="POST"
                                                    class="inline-flex border-l border-slate-200 shrink-0"
                                                    onsubmit="return confirm('{{ __('pages/admin/articles.confirm_delete_translation') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-1.5 py-1 text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors text-xs font-bold leading-none"
                                                            title="{{ __('pages/admin/articles.delete_translation') }}">
                                                        &times;
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        @if ($canCreate)
                                            <a href="{{ route('admin.articles-trans.create', $article->id) }}?locale={{ $localeCode }}"
                                            class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-red-50 border border-dashed border-red-300 text-red-600 hover:bg-red-100 hover:border-red-400 transition-colors shrink-0 whitespace-nowrap"
                                            title="{{ __('pages/admin/articles.add_lang_translation', ['lang' => $localeProps['name']]) }}">
                                                <span class="">{{ strtoupper($localeCode) }}</span>
                                                <span class="text-[10px] font-bold">+</span>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs bg-red-50 border border-dashed border-red-200 text-red-300 cursor-not-allowed shrink-0 whitespace-nowrap"
                                                title="{{ __('pages/admin/articles.no_permission_add_translation') }}">
                                                {{ strtoupper($localeCode) }}
                                            </span>
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        </td>

                        {{-- Gallery --}}
                        <td class="py-3.5 px-4">
                            <livewire:admin.content-gallery
                                :model-type="\App\Models\Article::class"
                                :model-id="$article->id"
                                collection="content_imgs"
                                :key="'gallery-article-'.$article->id" />
                        </td>

                        {{-- Actions Column --}}
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @hasanyrole('super-admin|editor')
                                    <a href="{{ route('admin.articles.edit', $article->id) }}"
                                       class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors">
                                        {{ __('pages/admin/articles.edit_main') }}
                                    </a>

                                    <form action="{{ route('admin.articles.destroy', $article->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('{{ __('pages/admin/articles.confirm_delete_article') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                            {{ __('pages/admin/articles.delete') }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 italic text-xs">{{ __('pages/admin/articles.translations_only') }}</span>
                                @endhasanyrole
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $articles->links() }}
    </div>
@endsection

@push('scripts')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            if (typeof window.showToast === 'function') {
                @if(session('success'))
                    window.showToast({
                        icon: 'success',
                        title: @json(__('pages/admin/articles.toast_success')),
                        text: @json(session('success')),
                    });
                @elseif(session('error'))
                    window.showToast({
                        icon: 'error',
                        title: @json(__('pages/admin/articles.toast_error')),
                        text: @json(session('error')),
                    });
                @elseif(session('warning'))
                    window.showToast({
                        icon: 'warning',
                        title: @json(__('pages/admin/articles.toast_warning')),
                        text: @json(session('warning')),
                    });
                @elseif(session('info'))
                    window.showToast({
                        icon: 'info',
                        title: @json(__('pages/admin/articles.toast_info')),
                        text: @json(session('info')),
                    });
                @endif
            }
        });
    </script>
@endpush