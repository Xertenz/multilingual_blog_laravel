<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;

class Comment extends Model
{
    //

    protected $fillable = [
        'user_id',
        'commentable_type',
        'commentable_id',
        //'article_id', 
        'parent_id',
        'type',
        'body',
        'locale',
        'mentioned_user_ids'
    ];
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
    */
    /**
     * العلاقة المرنة التي تربط التعليق بأي نموذج (Article, CommunityCase, etc.)
     */
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->oldest();
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function reactions()
    {
        return $this->morphMany(Reaction::class, 'reactionable');
    }

    // هذه الدالة هي Accessor اي انها نستعدى تلقائيا عند طلب العنصر formatted_body من اي اوبجكت من Comment
    // يعني تستدعى عندما نطلب $comment->formatted_body لذلك تسمى attribute
    // الدالة يجب ان تبدأ بـ get وتنتهي بـ Attribute
    public function getFormattedBodyAttribute()
    {
        $escapedBody = e($this->body);

        $mentionedByName = $this->relationLoaded('mentionedUsers')
            ? $this->mentionedUsers->keyBy('name')
            : collect();

        return preg_replace_callback('/@([a-zA-Z0-9_]{2,30})/', function ($matches) use ($mentionedByName) {
            $username = $matches[1];
            $user = $mentionedByName->get($username);

            if ($user) {
                $profileUrl = e(route('profile.show', $user->id));
                $safeName = e($username);

                return '<a href="' . $profileUrl . '" class="text-blue-500 font-semibold">@' . $safeName . '</a>';
            }

            return '@' . e($username);
        }, $escapedBody);
    }


    public function mentionedUsers()
    {
        return $this->belongsToMany(User::class, 'comment_user_mentions', 'comment_id', 'user_id');
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }


    // for votes (upvote/downvote)
    public function votes()
    {
        return $this->morphMany(Vote::class, 'votable');
    }
    // حساب مجموع النقاط الإجمالي للتعليق (Upvotes - Downvotes)
    public function getScoreAttribute()
    {
        if ($this->relationLoaded('votes')) {
            return (int) $this->votes->sum('vote');
        }

        return (int) $this->votes()->sum('vote');
    }
    // معرفة تصويت المستخدم الحالي (إن وجد)
    public function getUserVoteAttribute()
    {
        if (!Auth::check()) {
            return null;
        }

        $userId = (int) Auth::id();

        if ($this->relationLoaded('votes')) {
            $vote = $this->votes->firstWhere('user_id', $userId);
            return $vote ? (int) $vote->vote : null;
        }

        $vote = $this->votes()->where('user_id', $userId)->first();
        return $vote ? (int) $vote->vote : null;
    }
}
