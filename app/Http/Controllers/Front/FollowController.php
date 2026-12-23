<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Follow;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(Request $request, string $type, int $id)
    {
        $config = [
            'author' => [
                'model'   => User::class,
                'section' => null,
            ],
            'article_category' => [
                'model'   => Category::class,
                'section' => 'article',
            ],
            'article_tag' => [
                'model'   => Tag::class,
                'section' => 'article',
            ],
            'book_category' => [
                'model'   => Category::class,
                'section' => 'book',
            ],
            'book_tag' => [
                'model'   => Tag::class,
                'section' => 'book',
            ],
            'game_category' => [
                'model'   => Category::class,
                'section' => 'game',
            ],
            'game_tag' => [
                'model'   => Tag::class,
                'section' => 'game',
            ],
            'media_summary_category' => [
                'model'   => Category::class,
                'section' => 'media_summary',
            ],
            'media_summary_tag' => [
                'model'   => Tag::class,
                'section' => 'media_summary',
            ],
            'story_category' => [
                'model'   => Category::class,
                'section' => 'story',
            ],
            'story_tag' => [
                'model'   => Tag::class,
                'section' => 'story',
            ],
        ];

        abort_unless(isset($config[$type]), 404);

        $modelClass = $config[$type]['model'];
        $section = $config[$type]['section'];

        $query = $modelClass::query();

        if ($section !== null) {
            $query->where('section', $section);
        }

        if ($modelClass === Category::class) {
            $query->where('is_active', true);
        }

        $target = $query->findOrFail($id);
        $user = $request->user();

        if ($modelClass === User::class && $user->id === $target->id) {
            return response()->json([
                'message' => __('You cannot follow yourself.'),
            ], 422);
        }

        $morphType = $target->getMorphClass();
        $morphId = $target->getKey();

        $existing = Follow::query()
            ->where('user_id', $user->id)
            ->where('followable_type', $morphType)
            ->where('followable_id', $morphId)
            ->first();

        if ($existing) {
            $existing->delete();
            $followed = false;
        } else {
            Follow::query()->create([
                'user_id'         => $user->id,
                'followable_type' => $morphType,
                'followable_id'   => $morphId,
            ]);
            $followed = true;
        }

        $followersCount = $target instanceof User
            ? $target->authorFollowers()->count()
            : $target->followers()->count();

        return response()->json([
            'followed'        => $followed,
            'followers_count' => $followersCount,
        ]);
    }
}
