@php
    $isBanned = $isBanned ?? (auth()->check() && method_exists(auth()->user(), 'isBanned') && auth()->user()->isBanned());
@endphp

<li wire:key="comment-item-{{ $comment->id }}">
    {{-- إضافة wire:key لمنع الوميض وضمان استقرار العنصر --}}
    <div id="comment-{{ $comment->id }}"
         class="bg-slate-900/50 mb-4 p-4 rounded-xl border border-slate-800 text-sm transition-all duration-300 ease-in-out">

        <div class="flex justify-between items-center mb-2">
            <div class="capitalize whitespace-normal text-slate-100 font-bold text-sm flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full {{ $comment->author ? 'bg-red-500' : 'bg-slate-600' }}"></span>

                @if($comment->author)
                    @php
                        $avatarUrl = $comment->author->hasMedia('avatar_imgs')
                            ? $comment->author->getFirstMediaUrl('avatar_imgs', 'thumb')
                            : asset('images/default-avatar-150x150.jpg');
                    @endphp

                    <a href="{{ route('profile.show', $comment->author->id) }}" class="flex items-center gap-2.5 group hover:opacity-95 transition">
                        <div class="w-8 h-8 rounded-full overflow-hidden bg-slate-800 border border-slate-700/80 flex items-center justify-center shrink-0 group-hover:border-red-500/50 transition">
                            @if($avatarUrl)
                                <img
                                    src="{{ $avatarUrl }}"
                                    alt="{{ $comment->author->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <span class="text-xs text-red-400 font-bold uppercase">{{ substr($comment->author->name, 0, 2) }}</span>
                            @endif
                        </div>

                        <span class="group-hover:underline">
                            {{ $comment->author->name }}
                        </span>
                    </a>
                @else
                    <span class="text-slate-400 italic font-normal text-xs">{{ __('components/comments.deleted_account') }}</span>
                @endif

                <!-- شارة نوع التعليق (Badge) تظهر فقط إذا لم يكن التعليق من النوع الافتراضي comment -->
                @php
                    $typeBadges = [
                        'evidence' => ['icon' => '🔎', 'label' => __('components/comments.types.evidence'), 'class' => 'bg-red-950/80 text-red-400 border-red-800/60'],
                        'hint' => ['icon' => '💡', 'label' => __('components/comments.types.hint'), 'class' => 'bg-amber-950/80 text-amber-400 border-amber-800/60'],
                        'question' => ['icon' => '❓', 'label' => __('components/comments.types.question'), 'class' => 'bg-sky-950/80 text-sky-400 border-sky-800/60'],
                    ];
                @endphp

                @if(isset($typeBadges[$comment->type]))
                    <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded border font-semibold {{ $typeBadges[$comment->type]['class'] }}">
                        <span>{{ $typeBadges[$comment->type]['icon'] }}</span>
                        <span>{{ $typeBadges[$comment->type]['label'] }}</span>
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <p class="text-slate-400 text-xs">{{ $comment->created_at->diffForHumans(['parts' => 1, 'short' => true]) }}</p>
                @auth
                    @if($comment->user_id !== auth()->id() && !$isBanned)
                        <button type="button"
                                onclick="openReportModal('comment', {{ $comment->id }})"
                                class="text-xs text-gray-500 hover:text-rose-400 transition ml-2">
                            🚨
                        </button>
                    @endif
                @endauth
            </div>
        </div>

        <p class="ms-4 mb-2 text-slate-200 text-sm leading-relaxed" style="white-space: pre-wrap">{!! $comment->formatted_body !!}</p>

        <!-- شريط التفاعلات (Reactions) -->
        <div class="flex flex-wrap items-center gap-1.5 ms-4 my-2.5">

            <!-- نظام التصويت Upvote / Downvote المصغر -->
            @php
                $userVote = Auth::check() ? $comment->votes->where('user_id', Auth::id())->first()?->vote : null;
            @endphp
            <div class="inline-flex items-center gap-1.5 bg-slate-800/80 border border-slate-700/60 rounded-md p-0.5 text-xs">
                <button type="button"
                        wire:click="vote({{ $comment->id }}, 1)"
                        @if($isBanned) disabled @endif
                        class="px-1.5 py-0.5 rounded transition text-xs disabled:opacity-40 disabled:pointer-events-none {{ $userVote === 1 ? 'text-emerald-400 font-bold bg-emerald-950/60' : 'text-slate-400 hover:text-emerald-400' }}">
                    ▲
                </button>
                <span class="font-bold text-slate-200 px-1 text-xs">{{ $comment->score }}</span>
                <button type="button"
                        wire:click="vote({{ $comment->id }}, -1)"
                        @if($isBanned) disabled @endif
                        class="px-1.5 py-0.5 rounded transition text-xs disabled:opacity-40 disabled:pointer-events-none {{ $userVote === -1 ? 'text-rose-400 font-bold bg-rose-950/60' : 'text-slate-400 hover:text-rose-400' }}">
                    ▼
                </button>
            </div>

            @php
                $reactionTypes = [
                    'like' => ['icon' => '👍'],
                    'dislike' => ['icon' => '👎'],
                    'shocked' => ['icon' => '😲'],
                    'confused' => ['icon' => '😕'],
                    'sad' => ['icon' => '😢'],
                    'angry' => ['icon' => '😡'],
                    'mind_blown' => ['icon' => '🤯'],
                ];
                $userReaction = Auth::check() ? $comment->reactions->where('user_id', Auth::id())->first() : null;
            @endphp

            @foreach($reactionTypes as $key => $data)
                @php
                    $count = $comment->reactions->where('type', $key)->count();
                    $isActive = $userReaction && $userReaction->type === $key;
                @endphp
                <button type="button"
                        wire:click="toggleReaction({{ $comment->id }}, '{{ $key }}')"
                        @if($isBanned) disabled @endif
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium transition border disabled:opacity-40 disabled:pointer-events-none
                        {{ $isActive
                            ? 'bg-red-950/80 text-red-400 border-red-800/60 shadow-sm'
                            : 'bg-slate-800/60 text-gray-300 border-slate-700/50 hover:bg-slate-800 hover:text-white'
                        }}">
                    <span>{{ $data['icon'] }}</span>
                    <span class="text-xs">{{ $count > 0 ? $count : '' }}</span>
                </button>
            @endforeach
        </div>

        <!-- أزرار الإجراءات -->
        <div class="actions my-2 ms-4 flex justify-start gap-3 text-xs text-slate-400 font-medium">
            @auth
                @unless($isBanned)
                    <button wire:click="showReplyForm({{ $comment->id }})" class="hover:text-sky-400 transition">{{ __('components/comments.reply_action') }}</button>
                @endunless
            @endauth

            @if (Auth::check() && $comment->user_id && Auth::id() == $comment->user_id)
                @unless($isBanned)
                    <span class="text-slate-700">|</span>
                    <button wire:click="showEditForm({{ $comment->id }})" class="hover:text-amber-400 transition">{{ __('components/comments.edit_action') }}</button>
                @endunless
                <span class="text-slate-700">|</span>
                <button wire:confirm="{{ __('components/comments.delete_confirm') }}"
                        wire:loading.attr="disabled"
                        wire:click="deleteComment({{ $comment->id }})"
                        class="hover:text-rose-500 transition disabled:opacity-40">{{ __('components/comments.delete_action') }}</button>
            @endif
        </div>

        <!-- نموذج التعديل -->
        @if ($editingCommentId === $comment->id && !$isBanned)
            <div wire:transition class="my-3 ms-4" wire:key="edit-box-{{ $comment->id }}">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs text-slate-400 font-medium">{{ __('components/comments.type_label') }}</span>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.editCommentType === 'comment' ? 'bg-slate-700 text-white border-slate-600' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="editCommentType" value="comment" class="hidden">
                        <span>💬</span>
                        <span>{{ __('components/comments.types.comment') }}</span>
                    </label>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.editCommentType === 'evidence' ? 'bg-red-950/80 text-red-400 border-red-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="editCommentType" value="evidence" class="hidden">
                        <span>🔎</span>
                        <span>{{ __('components/comments.types.evidence') }}</span>
                    </label>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.editCommentType === 'hint' ? 'bg-amber-950/80 text-amber-400 border-amber-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="editCommentType" value="hint" class="hidden">
                        <span>💡</span>
                        <span>{{ __('components/comments.types.hint') }}</span>
                    </label>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.editCommentType === 'question' ? 'bg-sky-950/80 text-sky-400 border-sky-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="editCommentType" value="question" class="hidden">
                        <span>❓</span>
                        <span>{{ __('components/comments.types.question') }}</span>
                    </label>
                </div>

                <textarea
                    wire:model="editBody"
                    @keydown.enter.prevent="$wire.updateComment({{ $comment->id }})"
                    x-data
                    x-init="$el.focus()"
                    rows="3"
                    class="w-full text-sm text-slate-100 bg-slate-800 placeholder-slate-400 py-2.5 px-3 mb-2 rounded-lg border border-slate-700 focus:border-red-600 focus:ring-0 focus:outline-none"
                    style="field-sizing: content;"
                ></textarea>

                @error('editBody')
                    <p class="text-xs text-rose-400 mb-2">{{ $message }}</p>
                @enderror

                <div class="flex gap-2">
                    <button wire:click="updateComment({{ $comment->id }})"
                            wire:loading.attr="disabled"
                            class="bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">{{ __('components/comments.update_button') }}</button>
                    <button wire:click="hideEditForm" class="text-xs text-gray-400 hover:underline px-2 py-1">{{ __('components/comments.close_button') }}</button>
                </div>

            </div>
        @endif

        <!-- نموذج الرد -->
        @if ($replyToCommentId === $comment->id && !$isBanned)
            <div wire:transition class="my-3 ms-4" wire:key="reply-box-{{ $comment->id }}">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs text-slate-400 font-medium">{{ __('components/comments.type_label') }}</span>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.replyCommentType === 'comment' ? 'bg-slate-700 text-white border-slate-600' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="replyCommentType" value="comment" class="hidden">
                        <span>💬</span>
                        <span>{{ __('components/comments.types.comment') }}</span>
                    </label>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.replyCommentType === 'evidence' ? 'bg-red-950/80 text-red-400 border-red-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="replyCommentType" value="evidence" class="hidden">
                        <span>🔎</span>
                        <span>{{ __('components/comments.types.evidence') }}</span>
                    </label>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.replyCommentType === 'hint' ? 'bg-amber-950/80 text-amber-400 border-amber-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="replyCommentType" value="hint" class="hidden">
                        <span>💡</span>
                        <span>{{ __('components/comments.types.hint') }}</span>
                    </label>

                    <label class="cursor-pointer inline-flex items-center gap-1.5 text-xs px-2.5 py-1 rounded-md border transition"
                           :class="$wire.replyCommentType === 'question' ? 'bg-sky-950/80 text-sky-400 border-sky-800' : 'bg-slate-800/50 text-slate-400 border-slate-700'">
                        <input type="radio" wire:model="replyCommentType" value="question" class="hidden">
                        <span>❓</span>
                        <span>{{ __('components/comments.types.question') }}</span>
                    </label>
                </div>

                <textarea
                    wire:model="replyBody"
                    @keydown.enter.prevent="$wire.addReply({{ $comment->id }})"
                    x-data
                    x-init="$el.focus()"
                    placeholder="{{ __('components/comments.reply_placeholder') }}"
                    rows="3"
                    class="w-full text-sm text-slate-100 bg-slate-800 placeholder-slate-400 py-2.5 px-3 mb-2 rounded-lg border border-slate-700 focus:border-red-600 focus:ring-0 focus:outline-none"
                    style="field-sizing: content;"
                ></textarea>

                @error('replyBody')
                    <p class="text-xs text-rose-400 mb-2">{{ $message }}</p>
                @enderror

                <div class="flex gap-2">
                    <button wire:click="addReply({{ $comment->id }})"
                            wire:loading.attr="disabled"
                            class="bg-sky-600 hover:bg-sky-700 disabled:opacity-50 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">{{ __('components/comments.reply_button') }}</button>
                    <button wire:click="hideReplyForm" class="text-xs text-gray-400 hover:underline px-2 py-1">{{ __('components/comments.close_button') }}</button>
                </div>
            </div>
        @endif

        <!-- الردود المتداخلة -->
        <div class="ms-4 mt-3 border-l border-slate-800/85 pl-4 rtl:border-l-0 rtl:border-r rtl:pl-0 rtl:pr-4 space-y-3">
            @if($comment->replies->count() > 0)
                <ul class="space-y-3">
                    @foreach($comment->replies as $reply)
                        @include('livewire.partials.comment-item', ['comment' => $reply, 'isBanned' => $isBanned])
                    @endforeach
                </ul>
            @endif
        </div>

    </div>
</li>