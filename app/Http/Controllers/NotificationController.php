<?php

/*
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleTranslation;
use App\Models\BookTranslation;
use App\Models\Comment;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\GameTranslation;
use App\Models\MediaSummary;
use App\Models\MediaSummaryTranslation;
use App\Notifications\AuthorNewContentNotification;
use App\Notifications\CategoryNewContentNotification;
use App\Notifications\NewArticleFromFollowedAuthor;
use App\Notifications\NewArticleInFavoriteCategory;
use App\Notifications\NewCommentReactionNotification;
use App\Notifications\NewCommentReplyNotification;
use App\Notifications\SuggestionStatusUpdated;
use App\Notifications\TagNewContentNotification;
use App\Notifications\UserMentionedNotification;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class NotificationController extends Controller
{
    public function read(Request $request, string $notification_id)
    {
        $user = $request->user();
        $notification = $user
            ? $user->notifications()->where('id', $notification_id)->first()
            : null;

        if (!$notification) {
            return redirect()->back()->with('error', __('Notification not found.'));
        }

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        $data = $notification->data;
        $targetUrl = route('home.index');

        switch ($notification->type) {
            case NewCommentReplyNotification::class:
                $replyId = $data['reply_id'] ?? null;
                $replyComment = $replyId ? Comment::find($replyId) : null;

                if ($replyComment && $replyComment->commentable) {
                    $commentable = $replyComment->commentable;
                    $recipientLocale = $notification->notifiable->locale ?? LaravelLocalization::getCurrentLocale();
                    $senderLocale = $data['sender_locale'] ?? $replyComment->locale;

                    if ($commentable instanceof Article) {
                        $articleTrans = $commentable->translations()->where('locale', $recipientLocale)->first()
                            ?? ($senderLocale ? $commentable->translations()->where('locale', $senderLocale)->first() : null)
                            ?? $commentable->translations()->first();

                        if ($articleTrans) {
                            $baseUrl = LaravelLocalization::getLocalizedURL($articleTrans->locale, route('articles.show', [
                                'id'   => $articleTrans->id,
                                'slug' => $articleTrans->slug,
                            ]));

                            $targetUrl = $baseUrl . '#comment-' . $replyComment->id;
                        }
                    } elseif ($commentable instanceof CommunityCase) {
                        $targetUrl = route('community.cases.show', [
                            'id'   => $commentable->id,
                            'slug' => $commentable->slug,
                        ]) . '#comment-' . $replyComment->id;
                    }
                }
                break;

            case NewArticleInFavoriteCategory::class:
                if (isset($data['article_id'])) {
                    $article = Article::find($data['article_id']);
                    if ($article) {
                        $currentLocale = LaravelLocalization::getCurrentLocale();
                        $articleTrans = $article->translations()->where('locale', $currentLocale)->first()
                            ?? $article->translations()->first();

                        if ($articleTrans) {
                            $targetUrl = route('articles.show', [
                                'id'   => $articleTrans->id,
                                'slug' => $articleTrans->slug,
                            ]);
                        }
                    }
                }
                break;

            case NewCommentReactionNotification::class:
                $targetId = $data['reply_id'] ?? $data['comment_id'] ?? null;
                $comment = $targetId ? Comment::find($targetId) : null;

                if ($comment && $comment->commentable) {
                    $commentable = $comment->commentable;

                    if ($commentable instanceof Article) {
                        $recipientLocale = $notification->notifiable->locale ?? LaravelLocalization::getCurrentLocale();
                        $senderLocale = $data['sender_locale'] ?? $comment->locale;

                        $articleTrans = $commentable->translations()->where('locale', $recipientLocale)->first()
                            ?? ($senderLocale ? $commentable->translations()->where('locale', $senderLocale)->first() : null)
                            ?? $commentable->translations()->first();

                        if ($articleTrans) {
                            $baseUrl = LaravelLocalization::getLocalizedURL($articleTrans->locale, route('articles.show', [
                                'id'   => $articleTrans->id,
                                'slug' => $articleTrans->slug,
                            ]));

                            $targetUrl = $baseUrl . '#comment-' . $comment->id;
                        }
                    } elseif ($commentable instanceof CommunityCase) {
                        $targetUrl = route('community.cases.show', [
                            'id'   => $commentable->id,
                            'slug' => $commentable->slug,
                        ]) . '#comment-' . $comment->id;
                    }
                } else {
                    $transId = data_get($data, 'article_trans_id') ?? data_get($data, 'article_id');
                    if ($transId) {
                        $routeParams = ['id' => $transId];
                        if ($transSlug = data_get($data, 'article_trans_slug')) {
                            $routeParams['slug'] = $transSlug;
                        }
                        $targetUrl = route('articles.show', $routeParams) . ($targetId ? "#comment-{$targetId}" : '');
                    }
                }
                break;

            case UserMentionedNotification::class:
                if (isset($data['comment_id'])) {
                    $comment = Comment::find($data['comment_id']);

                    if ($comment && $comment->commentable) {
                        $commentable = $comment->commentable;
                        $anchor = '#comment-' . $comment->id;

                        if ($commentable instanceof Article) {
                            $recipientLocale = $notification->notifiable->locale ?? LaravelLocalization::getCurrentLocale();
                            $senderLocale = $data['sender_locale'] ?? $comment->locale;

                            $articleTrans = $commentable->translations()->where('locale', $recipientLocale)->first()
                                ?? ($senderLocale ? $commentable->translations()->where('locale', $senderLocale)->first() : null)
                                ?? $commentable->translations()->first();

                            if ($articleTrans) {
                                $baseUrl = LaravelLocalization::getLocalizedURL($articleTrans->locale, route('articles.show', [
                                    'id'   => $articleTrans->id,
                                    'slug' => $articleTrans->slug,
                                ]));

                                $targetUrl = $baseUrl . $anchor;
                            }
                        } elseif ($commentable instanceof CommunityCase) {
                            $targetUrl = route('community.cases.show', [
                                'id'   => $commentable->id,
                                'slug' => $commentable->slug,
                            ]) . $anchor;
                        }
                    }
                }
                break;

            case SuggestionStatusUpdated::class:
                $targetUrl = route('suggestions.index');
                break;

            case NewArticleFromFollowedAuthor::class:
                $articleTransId = $data['article_trans_id'] ?? null;
                $articleTrans = $articleTransId ? ArticleTranslation::find($articleTransId) : null;

                if (!$articleTrans && isset($data['article_id'])) {
                    $article = Article::find($data['article_id']);
                    if ($article) {
                        $recipientLocale = $notification->notifiable->locale ?? LaravelLocalization::getCurrentLocale();
                        $articleTrans = $article->translations()->where('locale', $recipientLocale)->first()
                            ?? $article->translations()->first();
                    }
                }

                if ($articleTrans) {
                    $targetUrl = LaravelLocalization::getLocalizedURL($articleTrans->locale, route('articles.show', [
                        'id'   => $articleTrans->id,
                        'slug' => $articleTrans->slug,
                    ]));
                }
                break;

            case AuthorNewContentNotification::class:
            case CategoryNewContentNotification::class:
            case TagNewContentNotification::class:
                $contentType = $data['content_type'] ?? null;
                $contentId = $data['content_id'] ?? null;
                $recipientLocale = $notification->notifiable->locale ?? LaravelLocalization::getCurrentLocale();

                if ($contentType && $contentId) {
                    switch ($contentType) {
                        case 'article':
                            $articleTrans = ArticleTranslation::find($contentId);
                            if ($articleTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('articles.show', [
                                    'id'   => $articleTrans->id,
                                    'slug' => $articleTrans->slug,
                                ]));
                            }
                            break;

                        case 'book':
                            $bookTrans = BookTranslation::find($contentId);
                            if ($bookTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('books.show', [
                                    'id'   => $bookTrans->id,
                                    'slug' => $bookTrans->slug,
                                ]));
                            }
                            break;

                        case 'game':
                            $gameTrans = GameTranslation::find($contentId);
                            if ($gameTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('games.show', $gameTrans->game_id ?? $gameTrans->id));
                            } else {
                                $game = Game::find($contentId);
                                if ($game) {
                                    $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('games.show', $game->id));
                                }
                            }
                            break;

                        case 'media':
                            $mediaTrans = MediaSummaryTranslation::find($contentId);
                            if ($mediaTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('media-summaries.show', $mediaTrans->media_summary_id ?? $mediaTrans->id));
                            } else {
                                $mediaSummary = MediaSummary::find($contentId);
                                if ($mediaSummary) {
                                    $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('media-summaries.show', $mediaSummary->id));
                                }
                            }
                            break;
                    }
                }

                $targetUrl = $targetUrl ?? LaravelLocalization::getLocalizedURL($recipientLocale, route('home.index'));
                break;

            default:
                $targetUrl = route('home.index');
                break;
        }

        return redirect($targetUrl);
    }

    public function updateLastRead(Request $request)
    {
        if ($request->user()) {
            $request->user()->update([
                'notifications_last_read_at' => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }
}

*/


namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleTranslation;
use App\Models\Book;
use App\Models\BookTranslation;
use App\Models\Comment;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\MediaSummary;
use App\Notifications\AuthorNewContentNotification;
use App\Notifications\CategoryNewContentNotification;
use App\Notifications\NewArticleFromFollowedAuthor;
use App\Notifications\NewArticleInFavoriteCategory;
use App\Notifications\NewCommentReactionNotification;
use App\Notifications\NewCommentReplyNotification;
use App\Notifications\SuggestionStatusUpdated;
use App\Notifications\TagNewContentNotification;
use App\Notifications\UserMentionedNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class NotificationController extends Controller
{
    public function read(Request $request, string $notification_id)
    {
        $user = $request->user();
        $notification = $user
            ? $user->notifications()->where('id', $notification_id)->first()
            : null;

        if (!$notification) {
            return redirect()->back()->with('error', __('Notification not found.'));
        }

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        $data = $notification->data;
        $recipientLocale = $notification->notifiable->locale ?? LaravelLocalization::getCurrentLocale();
        $targetUrl = route('home.index');

        switch ($notification->type) {
            case NewCommentReplyNotification::class:
                $replyId = $data['reply_id'] ?? null;
                $replyComment = $replyId ? Comment::find($replyId) : null;

                if ($replyComment && $replyComment->commentable) {
                    $senderLocale = $data['sender_locale'] ?? $replyComment->locale;
                    $url = $this->resolveCommentableUrl(
                        commentable: $replyComment->commentable,
                        commentId: $replyComment->id,
                        recipientLocale: $recipientLocale,
                        senderLocale: $senderLocale
                    );

                    if ($url) {
                        $targetUrl = $url;
                    }
                }
                break;

            case NewArticleInFavoriteCategory::class:
                if (isset($data['article_id'])) {
                    $article = Article::find($data['article_id']);
                    if ($article) {
                        $currentLocale = LaravelLocalization::getCurrentLocale();
                        $articleTrans = $article->translations()->where('locale', $currentLocale)->first()
                            ?? $article->translations()->first();

                        if ($articleTrans) {
                            $targetUrl = route('articles.show', [
                                'id'   => $articleTrans->id,
                                'slug' => $articleTrans->slug,
                            ]);
                        }
                    }
                }
                break;

            case NewCommentReactionNotification::class:
                $targetId = $data['reply_id'] ?? $data['comment_id'] ?? null;
                $comment = $targetId ? Comment::find($targetId) : null;

                if ($comment && $comment->commentable) {
                    $senderLocale = $data['sender_locale'] ?? $comment->locale;
                    $url = $this->resolveCommentableUrl(
                        commentable: $comment->commentable,
                        commentId: $comment->id,
                        recipientLocale: $recipientLocale,
                        senderLocale: $senderLocale
                    );

                    if ($url) {
                        $targetUrl = $url;
                    }
                } else {
                    $transId = data_get($data, 'article_trans_id') ?? data_get($data, 'article_id');
                    if ($transId) {
                        $routeParams = ['id' => $transId];
                        if ($transSlug = data_get($data, 'article_trans_slug')) {
                            $routeParams['slug'] = $transSlug;
                        }
                        $targetUrl = route('articles.show', $routeParams) . ($targetId ? "#comment-{$targetId}" : '');
                    }
                }
                break;

            case UserMentionedNotification::class:
                if (isset($data['comment_id'])) {
                    $comment = Comment::find($data['comment_id']);

                    if ($comment && $comment->commentable) {
                        $senderLocale = $data['sender_locale'] ?? $comment->locale;
                        $url = $this->resolveCommentableUrl(
                            commentable: $comment->commentable,
                            commentId: $comment->id,
                            recipientLocale: $recipientLocale,
                            senderLocale: $senderLocale
                        );

                        if ($url) {
                            $targetUrl = $url;
                        }
                    }
                }
                break;

            case SuggestionStatusUpdated::class:
                $targetUrl = route('suggestions.index');
                break;

            case NewArticleFromFollowedAuthor::class:
                $articleTransId = $data['article_trans_id'] ?? null;
                $articleTrans = $articleTransId ? ArticleTranslation::find($articleTransId) : null;

                if (!$articleTrans && isset($data['article_id'])) {
                    $article = Article::find($data['article_id']);
                    if ($article) {
                        $articleTrans = $article->translations()->where('locale', $recipientLocale)->first()
                            ?? $article->translations()->first();
                    }
                }

                if ($articleTrans) {
                    $targetUrl = LaravelLocalization::getLocalizedURL($articleTrans->locale, route('articles.show', [
                        'id'   => $articleTrans->id,
                        'slug' => $articleTrans->slug,
                    ]));
                }
                break;

            case AuthorNewContentNotification::class:
            case CategoryNewContentNotification::class:
            case TagNewContentNotification::class:
                $contentType = $data['content_type'] ?? null;
                $contentId = $data['content_id'] ?? null;

                if ($contentType && $contentId) {
                    switch ($contentType) {
                        case 'article':
                            $articleTrans = ArticleTranslation::find($contentId);
                            if ($articleTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('articles.show', [
                                    'id'   => $articleTrans->id,
                                    'slug' => $articleTrans->slug,
                                ]));
                            }
                            break;

                        case 'book':
                            $bookTrans = BookTranslation::find($contentId);
                            if ($bookTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('books.show', [
                                    'id'   => $bookTrans->id,
                                    'slug' => $bookTrans->slug,
                                ]));
                            }
                            break;

                        case 'game':
                            $gameTrans = \App\Models\GameTranslation::find($contentId);
                            if ($gameTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('games.show', $gameTrans->game_id ?? $gameTrans->id));
                            } else {
                                $game = Game::find($contentId);
                                if ($game) {
                                    $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('games.show', $game->id));
                                }
                            }
                            break;

                        case 'media':
                            $mediaTrans = \App\Models\MediaSummaryTranslation::find($contentId);
                            if ($mediaTrans) {
                                $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('media-summaries.show', $mediaTrans->media_summary_id ?? $mediaTrans->id));
                            } else {
                                $mediaSummary = MediaSummary::find($contentId);
                                if ($mediaSummary) {
                                    $targetUrl = LaravelLocalization::getLocalizedURL($recipientLocale, route('media-summaries.show', $mediaSummary->id));
                                }
                            }
                            break;
                    }
                }

                $targetUrl = $targetUrl ?? LaravelLocalization::getLocalizedURL($recipientLocale, route('home.index'));
                break;

            default:
                $targetUrl = route('home.index');
                break;
        }

        return redirect($targetUrl);
    }

    public function updateLastRead(Request $request)
    {
        if ($request->user()) {
            $request->user()->update([
                'notifications_last_read_at' => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }

    private function resolveCommentableUrl(
        Model $commentable,
        int $commentId,
        string $recipientLocale,
        ?string $senderLocale = null
    ): ?string {
        $anchor = '#comment-' . $commentId;

        if ($commentable instanceof Article) {
            $trans = $this->pickTranslation($commentable, $recipientLocale, $senderLocale);
            if ($trans) {
                $url = route('articles.show', [
                    'id'   => $trans->id,
                    'slug' => $trans->slug,
                ]);

                return LaravelLocalization::getLocalizedURL($trans->locale, $url) . $anchor;
            }
            return null;
        }

        if ($commentable instanceof Book) {
            $trans = $this->pickTranslation($commentable, $recipientLocale, $senderLocale);
            if ($trans) {
                $url = route('books.show', [
                    'id'   => $trans->id,
                    'slug' => $trans->slug,
                ]);

                return LaravelLocalization::getLocalizedURL($trans->locale, $url) . $anchor;
            }
            return null;
        }

        if ($commentable instanceof Game) {
            $trans = $this->pickTranslation($commentable, $recipientLocale, $senderLocale);
            $locale = $trans?->locale ?? $recipientLocale;
            $url = route('games.show', $commentable->id);

            return LaravelLocalization::getLocalizedURL($locale, $url) . $anchor;
        }

        if ($commentable instanceof MediaSummary) {
            $trans = $this->pickTranslation($commentable, $recipientLocale, $senderLocale);
            $locale = $trans?->locale ?? $recipientLocale;
            $url = route('media-summaries.show', $commentable->id);

            return LaravelLocalization::getLocalizedURL($locale, $url) . $anchor;
        }

        if ($commentable instanceof CommunityCase) {
            return route('community.cases.show', [
                'id'   => $commentable->id,
                'slug' => $commentable->slug,
            ]) . $anchor;
        }

        return null;
    }

    private function pickTranslation(Model $model, string $recipientLocale, ?string $senderLocale = null)
    {
        if (!method_exists($model, 'translations')) {
            return null;
        }

        return $model->translations()->where('locale', $recipientLocale)->first()
            ?? ($senderLocale ? $model->translations()->where('locale', $senderLocale)->first() : null)
            ?? $model->translations()->first();
    }
}
