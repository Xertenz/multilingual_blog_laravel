@extends('layouts.admin.master')

@section('title', __('pages/admin/articles.pending_articles'))

@section('content')
    {{-- Header Actions --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ __('pages/admin/articles.pending_moderation_heading') }}</h2>
            <p class="text-sm text-slate-500">{{ __('pages/admin/articles.pending_moderation_subtitle') }}</p>
        </div>
        <a href="{{ route('admin.articles.index') }}"
           class="bg-slate-600 hover:bg-slate-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all flex items-center gap-2">
            <span>&larr; {{ __('pages/admin/articles.all_articles') }}</span>
        </a>
    </div>

    {{-- Articles Table Container --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-6">{{ __('pages/admin/articles.id') }}</th>
                        <th class="py-3 px-6">{{ __('pages/admin/articles.title') }}</th>
                        <th class="py-3 px-6">{{ __('pages/admin/articles.writer') }}</th>
                        <th class="py-3 px-6">{{ __('pages/admin/articles.internal_title') }}</th>
                        <th class="py-3 px-6 text-right">{{ __('pages/admin/articles.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($articles as $article)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        {{-- ID --}}
                        <td class="py-3.5 px-6 text-xs text-slate-500">
                            #{{ $article->id }}
                        </td>

                        {{-- Title --}}
                        <td class="py-3.5 px-6 font-semibold text-slate-800">
                            {{ $article->translations->first()->title ?? __('pages/admin/articles.untitled') }}
                        </td>

                        {{-- Writer --}}
                        <td class="py-3.5 px-6 text-slate-600">
                            {{ $article->author->name ?? __('pages/admin/articles.unknown_writer') }}
                        </td>

                        {{-- Internal Title --}}
                        <td class="py-3.5 px-6 text-xs text-slate-500">
                            {{ $article->label }}
                        </td>

                        {{-- Actions --}}
                        <td class="py-3.5 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                {{-- زر الموافقة والنشر --}}
                                <form method="POST" action="{{ route('admin.articles.approve', $article->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        {{ __('pages/admin/articles.approve_and_publish') }}
                                    </button>
                                </form>

                                {{-- زر الرفض وإرجاعها لمسودة --}}
                                <form method="POST" action="{{ route('admin.articles.reject', $article->id) }}"
                                      onsubmit="return confirm('{{ __('pages/admin/articles.confirm_reject_article') }}');" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        {{ __('pages/admin/articles.reject') }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <span class="text-3xl mb-2">📥</span>
                                <p class="text-sm font-medium text-slate-600">{{ __('pages/admin/articles.no_pending_articles') }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ __('pages/admin/articles.no_pending_articles_subtitle') }}</p>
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
        {{ $articles->links() }}
    </div>
@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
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