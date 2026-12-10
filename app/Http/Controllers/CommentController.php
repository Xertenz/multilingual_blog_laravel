<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Book;
use App\Models\Comment;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\MediaSummary;
use App\Models\User;
use App\Notifications\NewCommentReplyNotification;
use App\Notifications\UserMentionedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CommentController extends Controller
{
    /*
    private const ALLOWED_COMMENTABLES = [
        Article::class,
        Book::class,
        Game::class,
        MediaSummary::class,
        CommunityCase::class,
    ];

    private function guardUser(Request $request, string $action, int $maxAttempts = 15): ?string
    {
        $user = Auth::user();

        if ($user && method_exists($user, 'isBanned') && $user->isBanned()) {
            $reason = $user->activePenalty?->reason ?? __('Account restricted');
            return "Your account is temporarily banned: {$reason}";
        }

        $key = "http_comments:{$action}:" . ($user?->id ?? $request->ip());
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            return "Too many requests. Please wait {$seconds} seconds.";
        }

        RateLimiter::hit($key, 60);
        return null;
    }

    private function cleanCommentBody(string $body): string
    {
        $clean = trim(strip_tags($body));
        return preg_replace("/\r\n|\r/", "\n", $clean) ?? $clean;
    }

    private function extractMentionIds(string $body): array
    {
        preg_match_all('/@([a-zA-Z0-9_]{2,30})/', $body, $matches);
        $usernames = array_unique($matches[1] ?? []);

        if (empty($usernames)) {
            return [];
        }

        return User::whereIn('name', $usernames)
            ->limit(10)
            ->pluck('id')
            ->toArray();
    }

    private function clearArticleCacheIfApplicable($commentable): void
    {
        if ($commentable instanceof Article) {
            $commentable->loadMissing('translations');
            foreach ($commentable->translations as $translation) {
                // Cache::forget("article_show_{$translation->id}_lang_{$translation->locale}");
            }
        }
    }

    public function store(Request $request)
    {
        if ($blockedMessage = $this->guardUser($request, 'store', 10)) {
            return $request->ajax()
                ? response()->json(['error' => $blockedMessage], 429)
                : back()->with('error', $blockedMessage);
        }

        $validated = $request->validate([
            'commentable_type' => ['required', 'string', Rule::in(self::ALLOWED_COMMENTABLES)],
            'commentable_id'   => ['required', 'integer', 'min:1'],
            'parent_id'        => ['nullable', 'integer', 'exists:comments,id'],
            'comment_body'     => ['required', 'string', 'min:2', 'max:1000'],
            'locale'           => ['nullable', 'string', Rule::in(LaravelLocalization::getSupportedLanguagesKeys())],
        ]);

        // @var class-string<\Illuminate\Database\Eloquent\Model> $commentableClass 
        $commentableClass = $validated['commentable_type'];
        $commentableModel = $commentableClass::findOrFail((int) $validated['commentable_id']);

        $parentComment = null;
        if (!empty($validated['parent_id'])) {
            $parentComment = Comment::where('id', (int) $validated['parent_id'])
                ->where('commentable_type', $commentableModel->getMorphClass())
                ->where('commentable_id', $commentableModel->getKey())
                ->firstOrFail();
        }

        $cleanBody = $this->cleanCommentBody($validated['comment_body']);
        if ($cleanBody === '') {
            return $request->ajax()
                ? response()->json(['error' => 'Comment cannot be empty.'], 422)
                : back()->withErrors(['comment_body' => 'Comment cannot be empty.']);
        }

        $mentionedUserIds = $this->extractMentionIds($cleanBody);
        $locale = $validated['locale'] ?? LaravelLocalization::getCurrentLocale();

        $comment_item = $commentableModel->comments()->create([
            'user_id'   => Auth::id(),
            'parent_id' => $parentComment?->id,
            'body'      => $cleanBody,
            'locale'    => $locale,
        ]);

        if (method_exists($comment_item, 'mentionedUsers')) {
            $comment_item->mentionedUsers()->sync($mentionedUserIds);
        }

        $this->clearArticleCacheIfApplicable($commentableModel);

        if ($parentComment !== null) {
            $receiver = $parentComment->author;
            $originalCommentLocale = $parentComment->locale;

            if ($receiver && (int) $receiver->id !== (int) Auth::id() && !in_array((int) $receiver->id, $mentionedUserIds, true)) {
                $receiver->notify(new NewCommentReplyNotification($comment_item, $originalCommentLocale));
            }
        }

        foreach ($mentionedUserIds as $userId) {
            if ((int) $userId !== (int) Auth::id()) {
                $user = User::find($userId);
                if ($user) {
                    $user->notify(new UserMentionedNotification($comment_item));
                }
            }
        }

        return back();
    }

    public function update(Request $request)
    {
        if ($blockedMessage = $this->guardUser($request, 'update', 15)) {
            return response()->json(['error' => $blockedMessage], 429);
        }

        $validated = $request->validate([
            'id'   => ['required', 'integer', 'exists:comments,id'],
            'body' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $comment_item = Comment::with('commentable')->findOrFail((int) $validated['id']);

        if ((int) Auth::id() !== (int) $comment_item->user_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $cleanBody = $this->cleanCommentBody($validated['body']);
        if ($cleanBody === '') {
            return response()->json(['error' => 'Comment cannot be empty.'], 422);
        }

        $mentionedUserIds = $this->extractMentionIds($cleanBody);

        $comment_item->update([
            'body' => $cleanBody,
        ]);

        if (method_exists($comment_item, 'mentionedUsers')) {
            $comment_item->mentionedUsers()->sync($mentionedUserIds);
        }

        foreach ($mentionedUserIds as $userId) {
            if ((int) $userId !== (int) Auth::id()) {
                $user = User::find($userId);
                if ($user) {
                    $user->notify(new UserMentionedNotification($comment_item));
                }
            }
        }

        $this->clearArticleCacheIfApplicable($comment_item->commentable);

        return response()->json([
            'message'  => 'Comment Updated Successfully',
            'new_body' => $comment_item->formatted_body ?? e($comment_item->body),
        ]);
    }

    public function delete(Request $request)
    {
        if ($blockedMessage = $this->guardUser($request, 'delete', 15)) {
            return response()->json(['error' => $blockedMessage], 429);
        }

        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:comments,id'],
        ]);

        $comment_item = Comment::with('commentable')->findOrFail((int) $validated['id']);

        if ((int) Auth::id() !== (int) $comment_item->user_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $commentable = $comment_item->commentable;

        $comment_item->votes()->delete();
        $comment_item->reactions()->delete();
        $comment_item->delete();

        $this->clearArticleCacheIfApplicable($commentable);

        return response()->json([
            'message' => 'Comment Deleted Successfully',
        ]);
    }
    */
}
