<?php

namespace App\Notifications;

use App\Models\ArticleTranslation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UserMentionedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public object $comment;

    public function __construct(object $comment)
    {
        $this->comment = $comment;
    }

    // طريقة التوصيل (نخزنها في قاعدة البيانات Database لتظهر في لوحة الإشعارات للمستخدم)
    public function via($notifiable): array
    {
        return ['database'];
    }


    /*
    // نخزن فقط البيانات الأساسية النظيفة
    public function toArray($notifiable): array
    {
        $isReply = $this->comment->parent_id !== null;

        return [
            'comment_id' => $this->comment->id,
            'article_id' => $this->comment->article_id,
            'user_name'  => $this->comment->user->name,
            'sender_locale' => $this->comment->locale, // 💡 تخزين لغة المُرسِل (لغة التعليق) هنا
            'message'    => 'أشار إليك ' . $this->comment->user->name . ' في ' . ($isReply ? 'رد' : 'تعليق') . '.',
        ];
    }
    */

    public function toArray($notifiable): array
    {
        $comment = $this->comment;
        $commentable = $comment->commentable ?? null;
        $isReply = $comment->parent_id !== null;

        $authorName = $comment->author?->name ?? '';
        $data = [
            'comment_id'    => $comment->id,
            'user_name'     => $authorName,
            'sender_locale' => $comment->locale,
            'message'       => 'أشار إليك ' . $authorName . ' في ' . ($isReply ? 'رد' : 'تعليق') . '.',
        ];

        if ($commentable instanceof \App\Models\Article) {
            $translation = $commentable->translations()->first();
            $data['article_id'] = $commentable->id;
            $data['article_trans_id'] = $translation?->id;
            $data['article_trans_slug'] = $translation?->slug;
        } elseif ($commentable instanceof \App\Models\CommunityCase) {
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
