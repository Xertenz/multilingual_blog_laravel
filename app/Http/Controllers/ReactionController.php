<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class ReactionController extends Controller
{
    private const REACTIONABLE_MODELS = [
        'article'        => \App\Models\Article::class,
        'book'           => \App\Models\Book::class,
        'game'           => \App\Models\Game::class,
        'media_summary'  => \App\Models\MediaSummary::class,
        'community_case' => \App\Models\CommunityCase::class,
        'comment'        => \App\Models\Comment::class,
    ];

    public function toggle(Request $request)
    {
        if ($blocked = $this->guardUser($request, 'content', 30)) {
            return $blocked;
        }

        $validated = $request->validate([
            'model_type' => ['required', 'string', 'in:' . implode(',', array_keys(self::REACTIONABLE_MODELS))],
            'id'         => ['required', 'integer', 'min:1'],
            'type'       => ['required', 'string', 'in:like,dislike'],
        ]);

        $modelClass = self::REACTIONABLE_MODELS[$validated['model_type']];
        $target = $modelClass::findOrFail((int) $validated['id']);
        $userId = (int) Auth::id();

        $existing = $target->reactions()->where('user_id', $userId)->first();

        if ($existing) {
            if ($existing->type === $validated['type']) {
                $existing->delete();
                $status = 'removed';
            } else {
                $existing->update(['type' => $validated['type']]);
                $status = 'updated';
            }
        } else {
            $target->reactions()->create([
                'user_id' => $userId,
                'type'    => $validated['type'],
            ]);
            $status = 'added';
        }

        return response()->json([
            'status'   => $status,
            'likes'    => $target->reactions()->where('type', 'like')->count(),
            'dislikes' => $target->reactions()->where('type', 'dislike')->count(),
        ]);
    }

    private function guardUser(Request $request, string $action, int $maxAttempts = 30)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        if (method_exists($user, 'isBanned') && $user->isBanned()) {
            $reason = $user->activePenalty?->reason ?? __('Account restricted');
            return response()->json(['error' => "Your account is temporarily banned: {$reason}"], 403);
        }

        $key = "reactions:{$action}:user:" . $user->id;
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json(['error' => "Too many requests. Please wait {$seconds} seconds."], 429);
        }

        RateLimiter::hit($key, 60);
        return null;
    }
}
