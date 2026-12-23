<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;

class TagNewContentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Model $content;
    public string $contentType;
    public ?Model $tag;

    public function __construct(Model $content, string $contentType, ?Model $tag = null)
    {
        $this->content = $content;
        $this->contentType = $contentType;
        $this->tag = $tag;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $title = $this->content->title ?? 'New Publication';

        $recipientLocale = $notifiable->locale ?? ($this->content->locale ?? app()->getLocale());
        $tagTrans = null;

        if ($this->tag && method_exists($this->tag, 'translations')) {
            $this->tag->loadMissing('translations');
            $tagTrans = $this->tag->translations->firstWhere('locale', $recipientLocale)
                ?? $this->tag->translations->firstWhere('locale', $this->content->locale ?? '')
                ?? $this->tag->translations->first();
        }

        $tagName = $tagTrans?->name
            ?? $this->tag?->label
            ?? 'Tag';

        $message = match ($this->contentType) {
            'article' => "A new article has been published under tag [{$tagName}]: {$title}",
            'book'    => "A new book summary has been published under tag [{$tagName}]: {$title}",
            'game'    => "A new game has been added under tag [{$tagName}]: {$title}",
            'media'   => "A new media summary has been published under tag [{$tagName}]: {$title}",
            'story'   => "A new story has been published under tag [{$tagName}]: {$title}",
            default   => "New content published under tag [{$tagName}]: {$title}",
        };

        return [
            'content_type' => $this->contentType,
            'content_id'   => $this->content->id,
            'tag_id'       => $this->tag?->id,
            'tag_name'     => $tagName,
            'title'        => $title,
            'message'      => $message,
        ];
    }
}
