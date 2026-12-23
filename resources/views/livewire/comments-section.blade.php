<section class="mt-16 pt-8 border-t border-gray-800">

    @php
        $totalComments = $model->comments()->count();
        $isBanned = auth()->check() && method_exists(auth()->user(), 'isBanned') && auth()->user()->isBanned();
    @endphp

    @if ($totalComments > 0)
        <h2 class="text-xl font-bold text-white mb-6">
            {{ trans_choice('components/comments.comments_count', $totalComments, ['count' => $totalComments]) }}
        </h2>
    @else
        <h2 class="text-xl font-bold text-gray-400 mb-6 italic">
            {{ __('components/comments.no_comments_yet') }}
        </h2>
    @endif

    <!-- نموذج إضافة تعليق جديد -->
    <div class="comments-wrapper mb-8 bg-slate-900/40 p-4 rounded-xl border border-slate-800">
        @auth
            @if ($isBanned)
                <div class="text-xs text-rose-300 bg-rose-950/60 border border-rose-800/70 rounded-lg px-4 py-3">
                    ⚠️ {{ __('components/comments.banned_message', ['reason' => auth()->user()->activePenalty?->reason ?? __('components/comments.account_restricted')]) }}
                </div>
            @else
                <form wire:submit.prevent="addComment" class="space-y-3">

                    <!-- أزرار اختيار نوع التعليق -->
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="text-xs text-slate-400 font-medium">{{ __('components/comments.type_label') }}</span>

                        <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                               :class="$wire.newCommentType === 'comment' ? 'bg-slate-700 text-white border-slate-600' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                            <input type="radio" wire:model="newCommentType" value="comment" class="hidden">
                            <span>💬</span>
                            <span>{{ __('components/comments.types.comment') }}</span>
                        </label>

                        <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                               :class="$wire.newCommentType === 'evidence' ? 'bg-red-950/80 text-red-400 border-red-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                            <input type="radio" wire:model="newCommentType" value="evidence" class="hidden">
                            <span>🔎</span>
                            <span>{{ __('components/comments.types.evidence') }}</span>
                        </label>

                        <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                               :class="$wire.newCommentType === 'hint' ? 'bg-amber-950/80 text-amber-400 border-amber-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                            <input type="radio" wire:model="newCommentType" value="hint" class="hidden">
                            <span>💡</span>
                            <span>{{ __('components/comments.types.hint') }}</span>
                        </label>

                        <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                               :class="$wire.newCommentType === 'question' ? 'bg-sky-950/80 text-sky-400 border-sky-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                            <input type="radio" wire:model="newCommentType" value="question" class="hidden">
                            <span>❓</span>
                            <span>{{ __('components/comments.types.question') }}</span>
                        </label>
                    </div>

                    @error('newCommentBody')
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                    @error('newCommentType')
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                    @error('rateLimit')
                        <p class="text-xs text-amber-400">{{ $message }}</p>
                    @enderror

                    <textarea
                        wire:model="newCommentBody"
                        rows="4"
                        placeholder="{{ __('components/comments.new_placeholder') }}"
                        class="w-full text-slate-200 bg-slate-800 placeholder-slate-500 py-3 px-4 rounded-xl border border-slate-700 transition duration-200 focus:border-red-600 focus:outline-none focus:ring-0 text-sm"
                        style="field-sizing: content;"
                    ></textarea>
                    <div class="flex justify-start">
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white font-semibold text-xs py-2 px-4 rounded-lg transition duration-200 cursor-pointer">
                            {{ __('components/comments.add_comment') }}
                        </button>
                    </div>
                </form>
            @endif
        @else
            <div class="flex items-center justify-between gap-3 text-xs text-slate-400">
                <span>{{ __('components/comments.login_prompt') }}</span>
                <a href="{{ route('login') }}"
                   class="px-3.5 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition shrink-0">
                    {{ __('components/comments.log_in') }}
                </a>
            </div>
        @endauth
    </div>

    <!-- شجرة التعليقات -->
    <div class="mt-6">
        <ul class="space-y-4">
            @foreach ($comments as $comment)
                @include('livewire.partials.comment-item', ['comment' => $comment])
            @endforeach
        </ul>
    </div>
</section>