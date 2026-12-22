<?php

namespace App\Http\Controllers\Member;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\StoryChapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoryChapterController extends Controller
{
    public function index(Request $request, Story $story)
    {
        $this->authorizeOwner($request, $story);

        if ($this->isCompletedShortStoryWithoutChapters($request, $story)) {
            return redirect()
                ->route('member.stories.edit', $story)
                ->with('info', 'القصص القصيرة المكتملة بدون فصول لا تحتاج إلى إدارة فصول منفصلة.');
        }

        $statusFilter = $request->query('status');

        $chapters = $story->chapters()
            ->when(
                in_array($statusFilter, ContentStatus::values(), true),
                fn($q) => $q->where('status', $statusFilter)
            )
            ->paginate(20)
            ->withQueryString();

        return view('member.stories.chapters.index', compact('story', 'chapters', 'statusFilter'));
    }

    public function create(Request $request, Story $story)
    {
        $this->authorizeOwner($request, $story);
        $this->ensureChaptersAllowed($request, $story);

        $nextChapterNumber = ($story->chapters()->withTrashed()->max('chapter_number') ?? 0) + 1;

        return view('member.stories.chapters.create', compact('story', 'nextChapterNumber'));
    }

    public function store(Request $request, Story $story)
    {
        $this->authorizeOwner($request, $story);
        $this->ensureChaptersAllowed($request, $story);

        $validated = $request->validate([
            'title'   => ['required', 'string', 'min:2', 'max:255'],
            'content' => ['required', 'string', 'min:50'],
            'action'  => ['nullable', Rule::in(['draft', 'submit'])],
        ]);

        $status = ($validated['action'] ?? 'draft') === 'submit'
            ? ContentStatus::PENDING
            : ContentStatus::DRAFT;

        $slug = (string) Str::of($validated['title'])->slug('-');
        $slug = $slug !== '' ? $slug : 'chapter';

        $chapter = DB::transaction(function () use ($story, $validated, $status, $slug) {
            // قفل سجل القصة مؤقتاً لتقليل احتمالية التضارب في ترقيم الفصول
            Story::whereKey($story->id)->lockForUpdate()->first();

            $nextChapterNumber = ($story->chapters()->withTrashed()->max('chapter_number') ?? 0) + 1;

            return $story->chapters()->create([
                'chapter_number'   => $nextChapterNumber,
                'title'            => trim($validated['title']),
                'slug'             => $slug,
                'content'          => $validated['content'],
                'status'           => $status,
                'rejection_reason' => null,
                'views'            => 0,
            ]);
        });

        return redirect()
            ->route('member.stories.chapters.edit', [$story, $chapter])
            ->with('success', $status === ContentStatus::PENDING
                ? 'تم حفظ الفصل وإرساله للمراجعة.'
                : 'تم حفظ الفصل كمسودة.');
    }

    public function edit(Request $request, Story $story, StoryChapter $chapter)
    {
        $this->authorizeOwner($request, $story);
        $this->ensureChaptersAllowed($request, $story);
        $this->ensureChapterBelongsToStory($story, $chapter);

        return view('member.stories.chapters.edit', compact('story', 'chapter'));
    }

    public function update(Request $request, Story $story, StoryChapter $chapter)
    {
        $this->authorizeOwner($request, $story);
        $this->ensureChaptersAllowed($request, $story);
        $this->ensureChapterBelongsToStory($story, $chapter);

        $validated = $request->validate([
            'title'   => ['required', 'string', 'min:2', 'max:255'],
            'content' => ['required', 'string', 'min:50'],
            'action'  => ['nullable', Rule::in(['keep', 'submit'])],
        ]);

        $slug = (string) Str::of($validated['title'])->slug('-');
        $slug = $slug !== '' ? $slug : $chapter->slug;

        $nextStatus = $chapter->status;
        $rejectionReason = $chapter->rejection_reason;

        if (($validated['action'] ?? 'keep') === 'submit') {
            $nextStatus = ContentStatus::PENDING;
            $rejectionReason = null;
        } elseif ($chapter->status === ContentStatus::PUBLISHED && !$this->isStaff($request)) {
            $nextStatus = ContentStatus::PENDING;
        }

        $chapter->update([
            'title'            => trim($validated['title']),
            'slug'             => $slug,
            'content'          => $validated['content'],
            'status'           => $nextStatus,
            'rejection_reason' => $rejectionReason,
        ]);

        return redirect()
            ->route('member.stories.chapters.edit', [$story, $chapter])
            ->with('success', 'تم تحديث الفصل بنجاح.');
    }

    public function submitForReview(Request $request, Story $story, StoryChapter $chapter)
    {
        $this->authorizeOwner($request, $story);
        $this->ensureChaptersAllowed($request, $story);
        $this->ensureChapterBelongsToStory($story, $chapter);

        if ($chapter->status === ContentStatus::PUBLISHED) {
            return back()->with('info', 'الفصل منشور بالفعل.');
        }

        $chapter->update([
            'status'           => ContentStatus::PENDING,
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'تم إرسال الفصل للمراجعة.');
    }

    public function destroy(Request $request, Story $story, StoryChapter $chapter)
    {
        $this->authorizeOwner($request, $story);
        $this->ensureChaptersAllowed($request, $story);
        $this->ensureChapterBelongsToStory($story, $chapter);

        $chapter->delete();

        return redirect()
            ->route('member.stories.chapters.index', $story)
            ->with('success', 'تم حذف الفصل.');
    }

    private function isCompletedShortStoryWithoutChapters(Request $request, Story $story): bool
    {
        if ($this->isStaff($request)) {
            return false;
        }

        return $story->type === 'short_story'
            && (bool) $story->is_completed
            && !$story->chapters()->withTrashed()->exists();
    }

    private function ensureChaptersAllowed(Request $request, Story $story): void
    {
        if ($this->isCompletedShortStoryWithoutChapters($request, $story)) {
            abort(403, 'لا يمكن إدارة فصول لقصة قصيرة مكتملة بدون فصول.');
        }
    }

    private function isStaff(Request $request): bool
    {
        $user = $request->user();

        return $user !== null
            && method_exists($user, 'hasRole')
            && $user->hasRole(['super-admin', 'editor']);
    }

    private function authorizeOwner(Request $request, Story $story): void
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        if (!$this->isStaff($request) && (int) $story->user_id !== (int) $user->id) {
            abort(403, 'غير مسموح لك بالوصول إلى فصول هذه القصة.');
        }
    }

    private function ensureChapterBelongsToStory(Story $story, StoryChapter $chapter): void
    {
        if ((int) $chapter->story_id !== (int) $story->id) {
            abort(404);
        }
    }
}
