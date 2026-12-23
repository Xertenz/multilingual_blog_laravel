<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\User;
use App\Notifications\NewCommentReactionNotification;
use App\Notifications\NewCommentReplyNotification;
use App\Notifications\UserMentionedNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CommentsSection extends Component
{
    public Model $model;

    public string $newCommentBody = '';
    public ?int $replyToCommentId = null;
    public string $replyBody = '';
    public ?int $editingCommentId = null;
    public string $editBody = '';

    public string $newCommentType = 'comment';
    public string $replyCommentType = 'comment';
    public string $editCommentType = 'comment';

    private const ALLOWED_TYPES = ['comment', 'question', 'hint', 'evidence'];
    private const ALLOWED_REACTION_TYPES = [
        'like',
        'dislike',
        'shocked',
        'confused',
        'sad',
        'angry',
        'mind_blown',
    ];

    public function mount(Model $model)
    {
        $this->model = $model;
    }

    private function guardUserAction(string $actionKey, int $maxAttempts = 15, bool $consumeLimit = true): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $user = Auth::user();

        if (method_exists($user, 'isBanned') && $user->isBanned()) {
            $reason = $user->activePenalty?->reason ?? __('components/comments.account_restricted');
            session()->flash('error', __('components/comments.banned_message', ['reason' => $reason]));
            return false;
        }

        $key = "comments:{$actionKey}:user:" . $user->id;
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('rateLimit', __('components/comments.rate_limit', ['seconds' => $seconds]));
            return false;
        }

        if ($consumeLimit) {
            RateLimiter::hit($key, 60);
        }

        return true;
    }

    private function sanitizeBody(string $body): string
    {
        $clean = strip_tags($body);
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $clean) ?? $clean;
        $clean = preg_replace("/\r\n|\r/", "\n", $clean) ?? $clean;

        return trim($clean);
    }

    private function extractMentionedUserIds(string $body): array
    {
        preg_match_all('/@([a-zA-Z0-9_]{2,30})/', $body, $matches);
        $usernames = array_values(array_unique($matches[1] ?? []));

        if (empty($usernames)) {
            return [];
        }

        return User::whereIn('name', $usernames)
            ->limit(10)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();
    }

    private function notifyMentionedUsers(Comment $comment, array $mentionedUserIds): void
    {
        $actorId = (int) Auth::id();
        $targetIds = array_values(array_filter($mentionedUserIds, fn($id) => (int) $id !== $actorId));

        if (empty($targetIds)) {
            return;
        }

        $users = User::whereIn('id', $targetIds)->get();
        foreach ($users as $user) {
            $user->notify(new UserMentionedNotification($comment));
        }
    }

    public function addComment()
    {
        if (!$this->guardUserAction('add_comment', 10)) {
            return;
        }

        $this->validate([
            'newCommentBody' => 'required|string|min:2|max:1000',
            'newCommentType' => ['required', 'string', Rule::in(self::ALLOWED_TYPES)],
        ]);

        $cleanBody = $this->sanitizeBody($this->newCommentBody);
        if ($cleanBody === '') {
            $this->addError('newCommentBody', __('components/comments.empty_comment_error'));
            return;
        }

        $this->saveComment($cleanBody, null, $this->newCommentType);
        $this->newCommentBody = '';
        $this->newCommentType = 'comment';
    }

    public function showReplyForm(int $commentId)
    {
        if (!$this->guardUserAction('open_reply', 30, false)) {
            return;
        }

        $this->editingCommentId = null;
        $this->replyToCommentId = $commentId;
        $this->replyBody = '';
    }

    public function hideReplyForm()
    {
        $this->replyToCommentId = null;
        $this->replyBody = '';
    }

    public function addReply(int $parentId)
    {
        if (!$this->guardUserAction('add_reply', 15)) {
            return;
        }

        $this->validate([
            'replyBody' => 'required|string|min:2|max:1000',
            'replyCommentType' => ['required', 'string', Rule::in(self::ALLOWED_TYPES)],
        ]);

        $parentComment = Comment::where('id', $parentId)
            ->where('commentable_type', $this->model->getMorphClass())
            ->where('commentable_id', $this->model->getKey())
            ->firstOrFail();

        $cleanBody = $this->sanitizeBody($this->replyBody);
        if ($cleanBody === '') {
            $this->addError('replyBody', __('components/comments.empty_reply_error'));
            return;
        }

        $this->saveComment($cleanBody, $parentComment->id, $this->replyCommentType);
        $this->hideReplyForm();
        $this->replyCommentType = 'comment';
    }

    public function showEditForm(int $commentId)
    {
        if (!$this->guardUserAction('open_edit', 30, false)) {
            return;
        }

        $this->hideReplyForm();
        $comment = Comment::findOrFail($commentId);

        if ((int) Auth::id() !== (int) $comment->user_id) {
            abort(403);
        }

        $this->editingCommentId = $commentId;
        $this->editBody = $comment->body;
        $this->editCommentType = in_array($comment->type, self::ALLOWED_TYPES, true)
            ? $comment->type
            : 'comment';
    }

    public function hideEditForm()
    {
        $this->editingCommentId = null;
        $this->editBody = '';
    }

    public function updateComment(int $commentId)
    {
        if (!$this->guardUserAction('update_comment', 15)) {
            return;
        }

        $this->validate([
            'editBody' => 'required|string|min:2|max:1000',
            'editCommentType' => ['required', 'string', Rule::in(self::ALLOWED_TYPES)],
        ]);

        $comment = Comment::findOrFail($commentId);

        if ((int) Auth::id() !== (int) $comment->user_id) {
            abort(403);
        }

        $cleanBody = $this->sanitizeBody($this->editBody);
        if ($cleanBody === '') {
            $this->addError('editBody', __('components/comments.empty_comment_error'));
            return;
        }

        $mentionedUserIds = $this->extractMentionedUserIds($cleanBody);

        $comment->update([
            'body' => $cleanBody,
            'type' => $this->editCommentType,
        ]);

        if (method_exists($comment, 'mentionedUsers')) {
            $comment->mentionedUsers()->sync($mentionedUserIds);
        }

        $this->notifyMentionedUsers($comment, $mentionedUserIds);
        $this->hideEditForm();
    }

    public function deleteComment(int $commentId)
    {
        if (!$this->guardUserAction('delete_comment', 20)) {
            return;
        }

        $comment = Comment::findOrFail($commentId);

        if ((int) Auth::id() !== (int) $comment->user_id) {
            abort(403);
        }

        $idsToDelete = [];

        DB::transaction(function () use ($comment, &$idsToDelete) {
            $idsToDelete = $this->collectDescendantCommentIds($comment->id);
            $idsToDelete[] = (int) $comment->id;

            Comment::whereIn('id', $idsToDelete)->each(function (Comment $item) {
                $item->votes()->delete();
                $item->reactions()->delete();

                if (method_exists($item, 'mentionedUsers')) {
                    $item->mentionedUsers()->detach();
                }
            });

            Comment::whereIn('id', $idsToDelete)->delete();
        });

        if ($this->replyToCommentId && in_array($this->replyToCommentId, $idsToDelete, true)) {
            $this->hideReplyForm();
        }

        if ($this->editingCommentId && in_array($this->editingCommentId, $idsToDelete, true)) {
            $this->hideEditForm();
        }
    }

    private function collectDescendantCommentIds(int $parentId): array
    {
        $ids = [];
        $children = Comment::where('parent_id', $parentId)->pluck('id');

        foreach ($children as $childId) {
            $childId = (int) $childId;
            $ids[] = $childId;
            $ids = array_merge($ids, $this->collectDescendantCommentIds($childId));
        }

        return $ids;
    }

    public function toggleReaction(int $commentId, string $type)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!$this->guardUserAction('comment_reaction', 40)) {
            return;
        }

        if (!in_array($type, self::ALLOWED_REACTION_TYPES, true)) {
            return;
        }

        $comment = Comment::findOrFail($commentId);
        $userId = (int) Auth::id();
        $existing = $comment->reactions()->where('user_id', $userId)->first();
        $reaction = null;
        $status = '';

        if ($existing) {
            if ($existing->type === $type) {
                $existing->delete();
                $status = 'removed';
            } else {
                $existing->update(['type' => $type]);
                $reaction = $existing;
                $status = 'updated';
            }
        } else {
            $reaction = $comment->reactions()->create([
                'user_id' => $userId,
                'type'    => $type,
            ]);
            $status = 'added';
        }

        if ($status !== 'removed' && $reaction && (int) $comment->user_id !== $userId) {
            $comment->author?->notify(new NewCommentReactionNotification($reaction));
        }
    }

    private function saveComment(string $body, ?int $parentId, string $type = 'comment')
    {
        $mentionedUserIds = $this->extractMentionedUserIds($body);

        $comment = $this->model->comments()->create([
            'user_id'   => Auth::id(),
            'parent_id' => $parentId,
            'type'      => $type,
            'body'      => $body,
            'locale'    => LaravelLocalization::getCurrentLocale(),
        ]);

        if (method_exists($comment, 'mentionedUsers')) {
            $comment->mentionedUsers()->sync($mentionedUserIds);
        }

        if ($comment->parent_id !== null) {
            $originalComment = Comment::find($comment->parent_id);
            $receiver = $originalComment?->author;

            if ($receiver && (int) $receiver->id !== (int) Auth::id() && !in_array((int) $receiver->id, $mentionedUserIds, true)) {
                $receiver->notify(new NewCommentReplyNotification($comment, $originalComment->locale));
            }
        }

        $this->notifyMentionedUsers($comment, $mentionedUserIds);
    }

    public function vote(int $commentId, int $requestedVote)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!$this->guardUserAction('comment_vote', 30)) {
            return;
        }

        if (!in_array($requestedVote, [1, -1], true)) {
            return;
        }

        $comment = Comment::findOrFail($commentId);
        $userId = (int) Auth::id();

        $existingVote = $comment->votes()
            ->where('user_id', $userId)
            ->first();

        if ($existingVote) {
            if ((int) $existingVote->vote === $requestedVote) {
                $existingVote->delete();
            } else {
                $existingVote->update(['vote' => $requestedVote]);
            }
        } else {
            $comment->votes()->create([
                'user_id' => $userId,
                'vote'    => $requestedVote,
            ]);
        }
    }

    public function render()
    {
        $replyWith = [
            'author',
            'mentionedUsers',
            'reactions',
            'votes',
        ];

        $comments = $this->model->comments()
            ->with([
                'author',
                'mentionedUsers',
                'reactions',
                'votes',
                'replies' => fn($q) => $q->with($replyWith)->oldest(),
                'replies.replies' => fn($q) => $q->with($replyWith)->oldest(),
            ])
            ->whereNull('parent_id')
            ->latest()
            ->get();

        return view('livewire.comments-section', compact('comments'));
    }
}
