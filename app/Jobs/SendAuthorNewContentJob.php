<?php

namespace App\Jobs;

use App\Notifications\AuthorNewContentNotification;
use App\Notifications\CategoryNewContentNotification;
use App\Notifications\TagNewContentNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;

class SendAuthorNewContentJob implements ShouldQueue
{
    use Queueable;

    public Model $content;
    public string $contentType;

    public function __construct(Model $content, string $contentType)
    {
        $this->content = $content;
        $this->contentType = $contentType;
    }

    public function handle(): void
    {
        // 1. تحديد الكاتب
        $author = $this->content->author
            ?? ($this->content->article->author ?? null)
            ?? ($this->content->book->author ?? null)
            ?? ($this->content->game->author ?? null)
            ?? ($this->content->mediaSummary->author ?? null);

        if (!$author) {
            return;
        }

        $authorId = $author->id;

        // 2. تحديد الكيان الأساسي والفئة والوسوم
        $parentModel = match ($this->contentType) {
            'article' => $this->content->article ?? $this->content,
            'book'    => $this->content->book ?? $this->content,
            'game'    => $this->content->game ?? $this->content,
            'media'   => $this->content->mediaSummary ?? $this->content,
            default   => $this->content,
        };

        $category = $parentModel->category ?? $this->content->category ?? null;
        $tags = ($parentModel && method_exists($parentModel, 'tags'))
            ? $parentModel->tags
            : (method_exists($this->content, 'tags') ? $this->content->tags : collect());

        // 3. لغة المحتوى المنشور
        $contentLocale = $this->content->locale ?? config('app.fallback_locale', 'en');
        $fallbackLocale = config('app.fallback_locale', 'en');

        $filterRecipients = function ($users) use ($authorId, $contentLocale, $fallbackLocale) {
            return collect($users)->filter(function ($user) use ($authorId, $contentLocale, $fallbackLocale) {
                if (!$user || $user->id === $authorId) {
                    return false;
                }
                $userLocale = $user->locale ?? $fallbackLocale;
                return $userLocale === $contentLocale;
            });
        };

        // 4. متابعو الكاتب
        $authorFollowers = collect();
        if (method_exists($author, 'authorFollowers')) {
            $author->loadMissing('authorFollowers');
            $authorFollowers = $filterRecipients($author->authorFollowers);
        }

        // 5. متابعو الفئة
        $categoryFollowers = collect();
        if ($category && method_exists($category, 'followers')) {
            $category->loadMissing('followers');
            $categoryFollowers = $filterRecipients($category->followers);
        }

        // 6. إرسال إشعار الكاتب
        foreach ($authorFollowers as $user) {
            $user->notify(new AuthorNewContentNotification($this->content, $this->contentType, $author));
        }

        $notifiedUserIds = $authorFollowers->pluck('id')->all();

        // 7. إرسال إشعار الفئة لمن لم يصله إشعار الكاتب
        if ($categoryFollowers->isNotEmpty()) {
            $pureCategoryFollowers = $categoryFollowers->reject(
                fn($user) => in_array($user->id, $notifiedUserIds, true)
            );

            foreach ($pureCategoryFollowers as $user) {
                $user->notify(new CategoryNewContentNotification($this->content, $this->contentType, $category));
                $notifiedUserIds[] = $user->id;
            }
        }

        // 8. إرسال إشعار الوسم لمن لم يصله إشعار الكاتب أو الفئة
        if ($tags && $tags->isNotEmpty()) {
            foreach ($tags as $tag) {
                if (!method_exists($tag, 'followers')) {
                    continue;
                }

                $tag->loadMissing('followers');
                $tagFollowers = $filterRecipients($tag->followers)
                    ->reject(fn($user) => in_array($user->id, $notifiedUserIds, true));

                foreach ($tagFollowers as $user) {
                    $user->notify(new TagNewContentNotification($this->content, $this->contentType, $tag));
                    $notifiedUserIds[] = $user->id;
                }
            }
        }
    }
}
