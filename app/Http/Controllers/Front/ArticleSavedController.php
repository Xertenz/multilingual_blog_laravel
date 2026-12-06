<?php

namespace App\Http\Controllers\Front;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleSavedController extends Controller
{
    public function toggle(Request $request, Article $article)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($article->status !== ContentStatus::PUBLISHED) {
            return response()->json([
                'success' => false,
                'message' => __('This article is not available.'),
            ], 404);
        }

        $result = $user->savedArticles()->toggle($article->id);
        $isSaved = count($result['attached']) > 0;

        return response()->json([
            'success'  => true,
            'is_saved' => $isSaved,
            'message'  => $isSaved ? __('Saved to favorites') : __('Removed from favorites'),
        ]);
    }
}
