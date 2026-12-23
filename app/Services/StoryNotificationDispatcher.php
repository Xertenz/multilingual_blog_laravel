<?php

namespace App\Services;

use App\Enums\ContentStatus;
use App\Models\Story;
use App\Notifications\AuthorNewContentNotification;
use App\Notifications\CategoryNewContentNotification;
use App\Notifications\TagNewContentNotification;
use Illuminate\Support\Facades\DB;

class StoryNotificationDispatcher
{
    public function dispatchIfPublished(Story $story): void
    {
        if ($story->status !== ContentStatus::PUBLISHED || !is_null($story->notification_sent_at)) {
            return;
        }

        $claimed = DB::table('stories')
            ->where('id', $story->id)
            ->whereNull('notification_sent_at')
            ->update(['notification_sent_at' => now()]);

        if ($claimed === 0) {
            return;
        }

        $story->refresh();
        $story->loadMissing(['author', 'category', 'tags']);

        $contentLocale = $story->locale ?? config('app.fallback_locale', 'en');
        $fallbackLocale = config('app.fallback_locale', 'en');
        $authorId = (int) $story->user_id;

        $filterRecipients = function ($users) use ($authorId, $contentLocale, $fallbackLocale) {
            return collect($users)->filter(function ($user) use ($authorId, $contentLocale, $fallbackLocale) {
                if (!$user || (int) $user->id === $authorId) {
                    return false;
                }

                $userLocale = $user->locale ?? $fallbackLocale;
                return $userLocale === $contentLocale;
            });
        };

        $notifiedUserIds = [];

        // 1. متابعو الكاتب
        $author = $story->author;
        if ($author) {
            $rawAuthorFollowers = method_exists($author, 'authorFollowers')
                ? $author->authorFollowers()->get()
                : (method_exists($author, 'followers') ? $author->followers()->get() : collect());

            $authorFollowers = $filterRecipients($rawAuthorFollowers);

            foreach ($authorFollowers as $follower) {
                $follower->notify(new AuthorNewContentNotification($story, 'story', $author));
                $notifiedUserIds[(int) $follower->id] = true;
            }
        }

        // 2. متابعو الفئة (لمن لم يصله إشعار الكاتب)
        if ($story->category && method_exists($story->category, 'followers')) {
            $categoryFollowers = $filterRecipients($story->category->followers()->get())
                ->reject(fn($follower) => isset($notifiedUserIds[(int) $follower->id]));

            foreach ($categoryFollowers as $follower) {
                $follower->notify(new CategoryNewContentNotification($story, 'story', $story->category));
                $notifiedUserIds[(int) $follower->id] = true;
            }
        }

        // 3. متابعو الوسوم (لمن لم يصله إشعار الكاتب أو الفئة)
        if ($story->tags && $story->tags->isNotEmpty()) {
            foreach ($story->tags as $tag) {
                if (!method_exists($tag, 'followers')) {
                    continue;
                }

                $tagFollowers = $filterRecipients($tag->followers()->get())
                    ->reject(fn($follower) => isset($notifiedUserIds[(int) $follower->id]));

                foreach ($tagFollowers as $follower) {
                    $follower->notify(new TagNewContentNotification($story, 'story', $tag));
                    $notifiedUserIds[(int) $follower->id] = true;
                }
            }
        }
    }
}
