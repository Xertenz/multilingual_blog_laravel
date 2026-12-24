@extends('layouts.admin.master')
@section('title', __('pages/admin/games.page_title_index'))

@section('content')
    @php
        $canModerate = auth()->user()?->hasRole(['super-admin', 'editor']) ?? false;
    @endphp

    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ __('pages/admin/games.page_heading_index') }}</h2>
            <p class="text-sm text-slate-500">{{ __('pages/admin/games.page_subtitle_index') }}</p>
        </div>

        <div class="flex items-center gap-2">
            @hasanyrole('super-admin|editor')
                <a href="{{ route('admin.games.pending') }}"
                   class="bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-medium text-sm px-3.5 py-2 rounded-lg shadow-2xs whitespace-nowrap">
                    {{ __('pages/admin/games.pending_games') }}
                </a>
                <a href="{{ route('admin.games.pending-translations') }}"
                   class="bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-200 font-medium text-sm px-3.5 py-2 rounded-lg shadow-2xs whitespace-nowrap">
                    {{ __('pages/admin/games.pending_translations') }}
                </a>
            @endhasanyrole

            @hasanyrole('super-admin|editor|writer')
                <a href="{{ route('admin.games.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-sm flex items-center gap-2 whitespace-nowrap">
                    <span>{{ __('pages/admin/games.create_game') }}</span>
                </a>
            @endhasanyrole
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_category') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_cover_img') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_label') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_developer') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_status') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_views') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_translations') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/games.col_gallery') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/games.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($games as $game)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-slate-700 whitespace-nowrap">
                            <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs font-semibold border border-slate-200">
                                {{ $game->category?->translations->firstWhere('locale', app()->getLocale())?->name ?? $game->category?->label ?? __('pages/admin/games.no_category') }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="w-12 h-16 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                @if($game->getFirstMediaUrl('cover_imgs'))
                                    <img src="{{ $game->getFirstMediaUrl('cover_imgs') }}" alt="{{ __('pages/admin/games.col_cover_img') }}" class="w-full h-full object-cover"/>
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-[10px]">{{ __('pages/admin/games.no_cover') }}</div>
                                @endif
                            </div>
                        </td>

                        <td class="py-3.5 px-4 text-slate-600 text-xs whitespace-nowrap">
                            {{ $game->label }}
                        </td>

                        <td class="py-3.5 px-4 text-slate-600 text-xs whitespace-nowrap">
                            {{ $game->developer ?? '-' }} ({{ $game->published_year ?? '-' }})
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php
                                $statusVal = $game->status instanceof \App\Enums\ContentStatus
                                    ? $game->status->value
                                    : (string) $game->status;
                                $statusLabel = match($statusVal) {
                                    'published' => __('pages/admin/games.status_published'),
                                    'pending'   => __('pages/admin/games.status_pending'),
                                    default     => __('pages/admin/games.status_draft'),
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border
                                {{ $statusVal === 'published' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $statusVal === 'published' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 text-slate-600 font-medium whitespace-nowrap">
                            {{ number_format($game->views ?? 0) }}
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php
                                $translationMap = $game->translations->keyBy('locale');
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
                                                'published' => __('pages/admin/games.status_published'),
                                                'pending'   => __('pages/admin/games.status_pending'),
                                                'rejected'  => __('pages/admin/games.status_rejected'),
                                                default     => __('pages/admin/games.status_draft'),
                                            };
                                        @endphp
                                        <div class="inline-flex items-center bg-slate-50 border border-slate-200 rounded-lg shadow-2xs overflow-hidden shrink-0">
                                            @if ($canEdit)
                                                <a href="{{ route('admin.games-trans.edit', $existingTrans->id) }}"
                                                   class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-blue-600 hover:text-blue-800 hover:bg-blue-50 transition-colors whitespace-nowrap"
                                                   title="{{ __('pages/admin/games.edit_translation_title', ['lang' => $langName]) }}">
                                                    <span>{{ strtoupper($localeCode) }}</span>
                                                    <span class="text-[9px] px-1 py-0.5 rounded
                                                        {{ $transStatus === 'published' ? 'bg-emerald-100 text-emerald-700' : ($transStatus === 'pending' ? 'bg-amber-100 text-amber-700' : ($transStatus === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-600')) }}">
                                                        {{ $transStatusLabel }}
                                                    </span>
                                                </a>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-slate-400 whitespace-nowrap"
                                                      title="{{ __('pages/admin/games.read_only_translation_title') }}">
                                                    <span>{{ strtoupper($localeCode) }}</span>
                                                    <span class="text-[9px] px-1 py-0.5 rounded bg-slate-200 text-slate-600">
                                                        {{ $transStatusLabel }}
                                                    </span>
                                                </span>
                                            @endif

                                            @if ($canModerate)
                                                <form action="{{ route('admin.games-trans.destroy', $existingTrans->id) }}"
                                                      method="POST" class="inline-flex border-s border-slate-200 shrink-0"
                                                      onsubmit="return confirm('{{ __('pages/admin/games.confirm_delete_translation') }}');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="px-1.5 py-1 text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors text-xs font-bold leading-none cursor-pointer">
                                                        &times;
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        @if ($canCreate)
                                            <a href="{{ route('admin.games-trans.create', $game->id) }}?locale={{ $localeCode }}"
                                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold bg-red-50 border border-dashed border-red-300 text-red-600 hover:bg-red-100 hover:border-red-400 transition-colors shrink-0 whitespace-nowrap"
                                               title="{{ __('pages/admin/games.add_translation_title', ['lang' => $langName]) }}">
                                                <span>{{ strtoupper($localeCode) }}</span>
                                                <span class="text-[10px] font-bold">+</span>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs bg-red-50 border border-dashed border-red-200 text-red-300 shrink-0 whitespace-nowrap"
                                                  title="{{ __('pages/admin/games.no_permission_add_translation') }}">
                                                {{ strtoupper($localeCode) }}
                                            </span>
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <livewire:admin.content-gallery
                                :model-type="\App\Models\Game::class"
                                :model-id="$game->id"
                                :collection="'content_imgs'"
                                :key="'gallery-game-'.$game->id" />
                        </td>

                        <td class="py-3.5 px-4 text-end whitespace-nowrap">
                            @php
                                $canEditGame = $canModerate || ($game->user_id === Auth::id());
                                $canDeleteGame = $canModerate;
                            @endphp
                            <div class="flex items-center justify-end gap-2">
                                @if($canEditGame)
                                    <a href="{{ route('admin.games.edit', $game->id) }}"
                                       class="bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors">
                                        {{ __('pages/admin/games.edit_main') }}
                                    </a>
                                @endif
                                @if($canDeleteGame)
                                    <form action="{{ route('admin.games.destroy', $game->id) }}"
                                          method="POST" class="inline"
                                          onsubmit="return confirm('{{ __('pages/admin/games.confirm_delete_game') }}');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                            {{ __('pages/admin/games.delete') }}
                                        </button>
                                    </form>
                                @elseif(!$canEditGame)
                                    <span class="text-slate-400 italic text-xs">{{ __('pages/admin/games.translations_only') }}</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $games->links() }}</div>
@endsection

@push('scripts')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                window.showToast({
                    icon: 'success',
                    title: @json(__('pages/admin/games.toast_success')),
                    text: @json(session('success')),
                });
            @elseif(session('error'))
                window.showToast({
                    icon: 'error',
                    title: @json(__('pages/admin/games.toast_error')),
                    text: @json(session('error')),
                });
            @elseif(session('info'))
                window.showToast({
                    icon: 'info',
                    title: @json(__('pages/admin/games.toast_info')),
                    text: @json(session('info')),
                });
            @endif
        });
    </script>
@endpush