<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewCommentReactionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public object $reaction;
    public object $comment;
    public object $user;

    public function __construct(object $reaction)
    {
        $this->reaction = $reaction;
        $this->comment = $reaction->reactionable;
        $this->user = $reaction->user;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $comment = $this->comment;
        $commentable = $comment->commentable ?? null;
        $isReplyFlag = !empty($comment->parent_id);

        $data = [
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'comment_id' => $isReplyFlag ? null : $comment->id,
            'reply_id' => $isReplyFlag ? $comment->id : null,
            'reaction_type' => $this->reaction->type,
            'sender_locale' => $comment->locale,
            'message' => "فاعل بـ ({$this->reaction->type}) على " . ($isReplyFlag ? 'ردك.' : 'تعليقك.'),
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
