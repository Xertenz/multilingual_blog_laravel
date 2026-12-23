<?php

namespace App\Http\Controllers\Member;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Story;
use App\Models\Tag;
use App\Notifications\AuthorNewContentNotification;
use App\Notifications\CategoryNewContentNotification;
use App\Notifications\TagNewContentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $stories = Story::query()
            ->where('user_id', $request->user()->id)
            ->with(['category.currentTranslation', 'category.translations'])
            ->withCount('chapters')
            ->when(
                in_array($statusFilter, ContentStatus::values(), true),
                fn($q) => $q->where('status', $statusFilter)
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('member.stories.index', compact('stories', 'statusFilter'));
    }

    public function create()
    {
        $locales = LaravelLocalization::getSupportedLocales();

        $categories = Category::forSection('story')
            ->active()
            ->ordered()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $tags = Tag::forSection('story')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->get();

        return view('member.stories.create', compact('locales', 'categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $validated = $request->validate([
            'title'       => ['required', 'string', 'min:3', 'max:255'],
            'type'        => ['required', Rule::in(['short_story', 'novel'])],
            'locale'      => ['required', 'string', Rule::in($validLocales)],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn($q) => $q->where('section', 'story')->where('is_active', true)),
            ],
            'tags'        => ['nullable', 'array', 'max:5'],
            'tags.*'      => [
                'integer',
                Rule::exists('tags', 'id')->where(fn($q) => $q->where('section', 'story')->where('is_active', true)),
            ],
            'synopsis'    => ['nullable', 'string', 'max:5000'],
            'is_completed' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'action'      => ['nullable', Rule::in(['draft', 'submit'])],
        ]);

        $status = ($validated['action'] ?? 'draft') === 'submit'
            ? ContentStatus::PENDING
            : ContentStatus::DRAFT;

        $slug = (string) Str::of($validated['title'])->slug('-');
        $slug = $slug !== '' ? $slug : 'story';

        $story = DB::transaction(function () use ($request, $validated, $status, $slug) {
            $story = Story::create([
                'user_id'          => $request->user()->id,
                'category_id'      => $validated['category_id'] ?? null,
                'type'             => $validated['type'],
                'locale'           => $validated['locale'],
                'title'            => trim($validated['title']),
                'slug'             => $slug,
                'synopsis'         => isset($validated['synopsis']) ? trim($validated['synopsis']) : null,
                'status'           => $status,
                'rejection_reason' => null,
                'is_completed'     => (bool) ($validated['is_completed'] ?? false),
                'views'            => 0,
            ]);

            if (!empty($validated['tags'])) {
                $story->tags()->sync($validated['tags']);
            }

            if ($request->hasFile('cover_image')) {
                $story->addMediaFromRequest('cover_image')
                    ->toMediaCollection('cover_imgs');
            }

            return $story;
        });

        return redirect()
            ->route('member.stories.edit', $story)
            ->with('success', $status === ContentStatus::PENDING
                ? 'تم حفظ القصة وإرسالها للمراجعة.'
                : 'تم حفظ القصة كمسودة.');
    }

    public function edit(Request $request, Story $story)
    {
        $this->authorizeOwner($request, $story);

        $story->load(['tags', 'chapters']);
        $locales = LaravelLocalization::getSupportedLocales();

        $categories = Category::forSection('story')
            ->active()
            ->ordered()
            ->with(['currentTranslation', 'translations'])
            ->get();

        $tags = Tag::forSection('story')
            ->active()
            ->with(['currentTranslation', 'translations'])
            ->get();

        return view('member.stories.edit', compact('story', 'locales', 'categories', 'tags'));
    }

    public function update(Request $request, Story $story)
    {
        $this->authorizeOwner($request, $story);

        $validLocales = LaravelLocalization::getSupportedLanguagesKeys();

        $validated = $request->validate([
            'title'       => ['required', 'string', 'min:3', 'max:255'],
            'type'        => ['required', Rule::in(['short_story', 'novel'])],
            'locale'      => ['required', 'string', Rule::in($validLocales)],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn($q) => $q->where('section', 'story')->where('is_active', true)),
            ],
            'tags'        => ['nullable', 'array', 'max:5'],
            'tags.*'      => [
                'integer',
                Rule::exists('tags', 'id')->where(fn($q) => $q->where('section', 'story')->where('is_active', true)),
            ],
            'synopsis'    => ['nullable', 'string', 'max:5000'],
            'is_completed' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'action'      => ['nullable', Rule::in(['keep', 'submit'])],
        ]);

        $slug = (string) Str::of($validated['title'])->slug('-');
        $slug = $slug !== '' ? $slug : $story->slug;

        DB::transaction(function () use ($request, $story, $validated, $slug) {
            $nextStatus = $story->status;
            $rejectionReason = $story->rejection_reason;

            if (($validated['action'] ?? 'keep') === 'submit') {
                $nextStatus = ContentStatus::PENDING;
                $rejectionReason = null;
            } elseif ($story->status === ContentStatus::PUBLISHED && ! $this->isStaff($request)) {
                // تعديل قصة منشورة من عضو يعيدها للمراجعة لحماية الجودة
                $nextStatus = ContentStatus::PENDING;
            }

            $story->update([
                'category_id'      => $validated['category_id'] ?? null,
                'type'             => $validated['type'],
                'locale'           => $validated['locale'],
                'title'            => trim($validated['title']),
                'slug'             => $slug,
                'synopsis'         => isset($validated['synopsis']) ? trim($validated['synopsis']) : null,
                'status'           => $nextStatus,
                'rejection_reason' => $rejectionReason,
                'is_completed'     => (bool) ($validated['is_completed'] ?? false),
            ]);

            $story->tags()->sync($validated['tags'] ?? []);

            if ($request->hasFile('cover_image')) {
                $story->clearMediaCollection('cover_imgs');
                $story->addMediaFromRequest('cover_image')
                    ->toMediaCollection('cover_imgs');
            }
        });

        return redirect()
            ->route('member.stories.edit', $story)
            ->with('success', 'تم تحديث القصة بنجاح.');
    }

    public function submitForReview(Request $request, Story $story)
    {
        $this->authorizeOwner($request, $story);

        if ($story->status === ContentStatus::PUBLISHED) {
            return back()->with('info', 'القصة منشورة بالفعل.');
        }

        $story->update([
            'status'           => ContentStatus::PENDING,
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'تم إرسال القصة للمراجعة.');
    }

    public function destroy(Request $request, Story $story)
    {
        $this->authorizeOwner($request, $story);

        $story->delete();

        return redirect()
            ->route('member.stories.index')
            ->with('success', 'تم حذف القصة.');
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
            abort(403, 'غير مسموح لك بالوصول إلى هذه القصة.');
        }
    }
}
