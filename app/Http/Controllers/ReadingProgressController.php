<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Book;
use App\Models\CommunityCase;
use App\Models\Game;
use App\Models\MediaSummary;
use App\Models\ReadingProgress;
use App\Models\Story;
use App\Models\StoryChapter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReadingProgressController extends Controller
{
    /**
     * @var array<string, class-string<Model>>
     */
    private const READABLE_TYPES = [
        'article' => Article::class,
        'book' => Book::class,
        'media_summary' => MediaSummary::class,
        'game' => Game::class,
        'community_case' => CommunityCase::class,

        'story' => Story::class,
        'story_chapter' => StoryChapter::class,
    ];

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:' . implode(',', array_keys(self::READABLE_TYPES))],
            'id' => ['required', 'integer', 'min:1'],
            'progress' => ['required', 'integer', 'between:0,100'],
            'last_position' => ['nullable', 'string', 'max:255'],
        ]);

        $modelClass = self::READABLE_TYPES[$validated['type']];
        $readable = $modelClass::query()->findOrFail($validated['id']);

        $record = ReadingProgress::recordProgress(
            userId: (int) $request->user()->id,
            readable: $readable,
            percent: (int) $validated['progress'],
            lastPosition: $validated['last_position'] ?? null,
        );

        return response()->json([
            'ok' => true,
            'progress_percent' => $record->progress_percent,
            'is_completed' => $record->is_completed,
        ]);
    }
}
