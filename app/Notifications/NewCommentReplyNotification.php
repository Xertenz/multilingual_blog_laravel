<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class NewCommentReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public object $reply_item;
    public string $original_comment_locale;

    public function __construct(object $reply_item, string $original_comment_locale)
    {
        $this->reply_item = $reply_item;
        $this->original_comment_locale = $original_comment_locale;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $reply = $this->reply_item;
        $commentable = $reply->commentable ?? null;
        $replyAuthorName = $reply->author?->name ?? Auth::user()?->name;

        $data = [
            'reply_author_name' => $replyAuthorName,
            'comment_body'      => $reply->body,
            'reply_id'          => $reply->id,
            'sender_locale'     => $this->original_comment_locale,
            'message'           => 'replied on your comment in this article',
        ];

        return $this->appendCommentableData($data, $commentable);
    }

    private function appendCommentableData(array $data, mixed $commentable): array
    {
        if ($commentable instanceof \App\Models\Article) {
            $translation = $commentable->translations()->first();
            $data['article_id'] = $commentable->id;
            $data['article_trans_id'] = $translation?->id;
            $data['article_trans_slug'] = $translation?->slug;
        } elseif ($commentable instanceof \App\Models\Book) {
            $translation = $commentable->translations()->first();
            $data['book_id'] = $commentable->id;
            $data['book_trans_id'] = $translation?->id;
            $data['book_trans_slug'] = $translation?->slug;
        } elseif ($commentable instanceof \App\Models\Game) {
            $translation = $commentable->translations()->first();
            $data['game_id'] = $commentable->id;
            $data['game_trans_id'] = $translation?->id;
            $data['game_trans_slug'] = $translation?->slug;
        } elseif ($commentable instanceof \App\Models\MediaSummary) {
            $translation = $commentable->translations()->first();
            $data['media_summary_id'] = $commentable->id;
            $data['media_trans_id'] = $translation?->id;
            $data['media_trans_slug'] = $translation?->slug;
        } elseif ($commentable instanceof \App\Models\CommunityCase) {
            $data['community_case_id'] = $commentable->id;
            $data['community_case_slug'] = $commentable->slug;
        } elseif ($commentable instanceof \App\Models\Story) {
            $data['story_id'] = $commentable->id;
            $data['story_slug'] = $commentable->slug;
        } elseif ($commentable instanceof \App\Models\StoryChapter) {
            $story = $commentable->story;
            $data['story_id'] = $story?->id;
            $data['story_slug'] = $story?->slug;
            $data['chapter_id'] = $commentable->id;
            $data['chapter_number'] = $commentable->chapter_number;
        }

        return $data;
    }
}
