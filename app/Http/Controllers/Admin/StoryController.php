<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\StoryChapter;
use App\Services\StoryNotificationDispatcher;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');
        $typeFilter = $request->query('type');
        $localeFilter = $request->query('locale');
        $search = trim((string) $request->query('search', ''));

        $stories = Story::query()
            ->with([
                'author:id,name,email',
                'category.currentTranslation',
                'category.translations',
            ])
            ->withCount([
                'chapters',
                'chapters as pending_chapters_count' => fn($q) => $q->where('status', ContentStatus::PENDING),
            ])
            ->when(
                in_array($statusFilter, ContentStatus::values(), true),
                fn($q) => $q->where('status', $statusFilter)
            )
            ->when(
                in_array($typeFilter, ['short_story', 'novel'], true),
                fn($q) => $q->where('type', $typeFilter)
            )
            ->when(
                $localeFilter !== null && $localeFilter !== '',
                fn($q) => $q->where('locale', $localeFilter)
            )
            ->when(
                $search !== '',
                fn($q) => $q->where('title', 'LIKE', "%{$search}%")
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.stories.index', compact(
            'stories',
            'statusFilter',
            'typeFilter',
            'localeFilter',
            'search'
        ));
    }

    public function show(Story $story)
    {
        $story->load([
            'author:id,name,email',
            'category.currentTranslation',
            'category.translations',
            'tags.currentTranslation',
            'tags.translations',
            //'chapters' => fn($q) => $q->orderBy('chapter_number'),
            'chapters', // مرتّبة تلقائياً بـ chapter_number داخل الموديل
        ]);

        return view('admin.stories.show', compact('story'));
    }

    public function approve(Story $story)
    {
        $story->update([
            'status'           => ContentStatus::PUBLISHED,
            'rejection_reason' => null,
            'published_at'     => $story->published_at ?? now(),
        ]);
        app(StoryNotificationDispatcher::class)->dispatchIfPublished($story);

        return back()->with('success', 'تمت الموافقة على القصة ونشرها.');
    }

    public function reject(Request $request, Story $story)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $story->update([
            'status'           => ContentStatus::REJECTED,
            'rejection_reason' => trim($validated['rejection_reason']),
        ]);

        return back()->with('success', 'تم رفض القصة وحفظ سبب الرفض.');
    }

    public function approveChapter(Story $story, StoryChapter $chapter)
    {
        abort_if((int) $chapter->story_id !== (int) $story->id, 404);

        $chapter->update([
            'status'           => ContentStatus::PUBLISHED,
            'rejection_reason' => null,
            'published_at'     => $chapter->published_at ?? now(),
        ]);

        return back()->with('success', 'تمت الموافقة على الفصل ونشره.');
    }

    public function rejectChapter(Request $request, Story $story, StoryChapter $chapter)
    {
        abort_if((int) $chapter->story_id !== (int) $story->id, 404);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $chapter->update([
            'status'           => ContentStatus::REJECTED,
            'rejection_reason' => trim($validated['rejection_reason']),
        ]);

        return back()->with('success', 'تم رفض الفصل وحفظ سبب الرفض.');
    }

    public function destroy(Story $story)
    {
        $story->delete();

        return redirect()
            ->route('admin.stories.index')
            ->with('success', 'تم حذف القصة.');
    }
}
