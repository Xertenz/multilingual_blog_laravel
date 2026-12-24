<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MediaSummary;
use App\Models\MediaSummaryTranslation;
use App\Models\Tag;
use App\Services\ContentNotificationDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaSummaryController extends Controller
{
    public function index()
    {
        $summaries = MediaSummary::with(['translations', 'author', 'category.translations', 'tags.translations'])
            ->withCount(['media as content_imgs_count' => function ($q) {
                $q->where('collection_name', 'content_imgs');
            }])
            ->latest()
            ->paginate(10);

        $supportedLocales = LaravelLocalization::getSupportedLocales();

        return view('admin.media_summaries.index', compact('summaries', 'supportedLocales'));
    }

    public function create(Request $request)
    {
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403, 'You are not allowed to create media summaries.');
        }

        $categories = Category::where('section', 'media_summary')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with('translations')
            ->get();

        $tags = Tag::where('section', 'media_summary')
            ->with('translations')
            ->get();

        return view('admin.media_summaries.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403, 'You are not allowed to create media summaries.');
        }

        $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where(fn($q) => $q->where('section', 'media_summary')->where('is_active', true)),
            ],
            'label' => 'required|string|unique:media_summaries,label|max:255',
            'tags' => 'nullable|array',
            'tags.*' => [
                'integer',
                Rule::exists('tags', 'id')->where(fn($q) => $q->where('section', 'media_summary')),
            ],
            'release_year' => 'nullable|integer|min:1900|max:2100',
            'imdb_rating' => 'nullable|numeric|min:0|max:10',
            'featured_img' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status' => ['sometimes', new Enum(ContentStatus::class)],
        ]);

        $status = $this->sanitizeStatusForUser(
            $request,
            $request->input('status'),
            ContentStatus::DRAFT->value
        );

        $summary = MediaSummary::create([
            'user_id' => Auth::id(),
            'label' => trim($request->label),
            'category_id' => (int) $request->category_id,
            'release_year' => $request->release_year,
            'imdb_rating' => $request->imdb_rating,
            'status' => $status,
            'views' => 0,
        ]);

        if ($request->has('tags')) {
            $summary->tags()->sync($request->input('tags', []));
        }

        if ($request->hasFile('featured_img')) {
            $file = $request->file('featured_img');
            $fileName = uniqid() . '.' . strtolower($file->getClientOriginalExtension());

            $summary->addMedia($file)
                ->usingFileName($fileName)
                ->withResponsiveImages()
                ->toMediaCollection('featured_imgs');
        }

        $this->dispatchReadyTranslationsForSummary($summary);

        return to_route('admin.media-summaries.index')
            ->with('success', 'Media Summary Created Successfully. Now add translations.');
    }

    public function edit(Request $request, int $id)
    {
        $mediaSummary = MediaSummary::with(['translations', 'media', 'tags'])->findOrFail($id);

        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403, 'You are not allowed to edit this media summary.');
        }

        if (
            !$request->user()->hasRole(['super-admin', 'editor'])
            && $mediaSummary->user_id !== $request->user()->id
        ) {
            abort(403, 'You are not allowed to edit this media summary.');
        }

        $categories = Category::where('section', 'media_summary')
            ->where(function ($query) use ($mediaSummary) {
                $query->where('is_active', true)
                    ->orWhere('id', $mediaSummary->category_id);
            })
            ->orderBy('sort_order')
            ->with('translations')
            ->get();

        $tags = Tag::where('section', 'media_summary')
            ->with('translations')
            ->get();

        return view('admin.media_summaries.edit', compact('mediaSummary', 'categories', 'tags'));
    }

    public function update(Request $request, int $id)
    {
        $summary = MediaSummary::findOrFail($id);

        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403, 'You are not allowed to update this media summary.');
        }

        if (
            !$request->user()->hasRole(['super-admin', 'editor'])
            && $summary->user_id !== $request->user()->id
        ) {
            abort(403, 'You are not allowed to update this media summary.');
        }

        $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn($q) => $q->where('section', 'media_summary')),
            ],
            'label' => [
                'required',
                'string',
                'max:255',
                Rule::unique('media_summaries', 'label')->ignore($id),
            ],
            'tags' => 'nullable|array',
            'tags.*' => [
                'integer',
                Rule::exists('tags', 'id')->where(fn($q) => $q->where('section', 'media_summary')),
            ],
            'release_year' => 'nullable|integer|min:1900|max:2100',
            'imdb_rating' => 'nullable|numeric|min:0|max:10',
            'featured_img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status' => ['sometimes', new Enum(ContentStatus::class)],
        ]);

        $canModerate = $request->user()->hasRole(['super-admin', 'editor']);
        $currentStatus = $summary->status instanceof ContentStatus
            ? $summary->status->value
            : (string) ($summary->status ?? ContentStatus::DRAFT->value);

        $writerCanToggleStatus = in_array($currentStatus, [
            ContentStatus::DRAFT->value,
            ContentStatus::PENDING->value,
        ], true);

        $nextStatus = ($canModerate || $writerCanToggleStatus)
            ? $this->sanitizeStatusForUser($request, $request->input('status'), $currentStatus)
            : $currentStatus;

        try {
            $summary->update([
                'label' => trim($request->label),
                'category_id' => (int) $request->category_id,
                'release_year' => $request->release_year,
                'imdb_rating' => $request->imdb_rating,
                'status' => $nextStatus,
            ]);

            $summary->tags()->sync($request->input('tags', []));

            if ($request->hasFile('featured_img')) {
                if ($summary->hasMedia('featured_imgs')) {
                    $summary->clearMediaCollection('featured_imgs');
                }
                $file = $request->file('featured_img');
                $fileName = uniqid() . '.' . strtolower($file->getClientOriginalExtension());
                $summary->addMedia($file)
                    ->usingFileName($fileName)
                    ->withResponsiveImages()
                    ->toMediaCollection('featured_imgs');
            }

            $summary->refresh();
            $this->dispatchReadyTranslationsForSummary($summary);

            return to_route('admin.media-summaries.index')
                ->with('success', 'Media Summary Updated Successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to update media summary: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, int $id)
    {
        $summary = MediaSummary::findOrFail($id);

        // المحرر/المدير: أي سجل. الكاتب: فقط سجله غير المنشور.
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            if ($summary->user_id !== $request->user()->id || $summary->status === ContentStatus::PUBLISHED) {
                abort(403, 'You are not allowed to delete this media summary.');
            }
        }

        try {
            $summary->clearMediaCollection('featured_imgs');
            $summary->clearMediaCollection('content_imgs');
            $summary->delete();

            return to_route('admin.media-summaries.index')
                ->with('success', 'Media Summary Deleted Successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Failed to delete: ' . $e->getMessage());
        }
    }

    // ===== رفع صور المحتوى (TinyMCE) =====
    public function uploadContentImg(Request $request)
    {
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }

        $request->validate([
            'media_summary_id' => 'required|numeric|exists:media_summaries,id',
            'content_img' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $summary = MediaSummary::findOrFail($request->media_summary_id);
        if (!$request->user()->hasRole(['super-admin', 'editor']) && $summary->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($request->hasFile('content_img')) {
            $file = $request->file('content_img');
            $fileName = uniqid() . '.' . strtolower($file->getClientOriginalExtension());
            $summary->addMedia($file)
                ->usingFileName($fileName)
                ->withResponsiveImages()
                ->toMediaCollection('content_imgs');
        }

        return response()->json(['content_imgs' => $summary->getMedia('content_imgs')]);
    }

    public function getMediaContentImgs(Request $request)
    {
        $summary = MediaSummary::findOrFail($request->media_summary_id);
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }
        if (!$request->user()->hasRole(['super-admin', 'editor']) && $summary->user_id !== $request->user()->id) {
            abort(403);
        }

        return response()->json($summary->getMedia('content_imgs')->all());
    }

    public function deleteContentImg(Request $request)
    {
        $media = Media::find($request->content_img_id);
        if (!$media) {
            return response()->json(['error' => 'error in delete media'], 400);
        }

        $summary = $media->model instanceof MediaSummary ? $media->model : null;
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }
        if (!$request->user()->hasRole(['super-admin', 'editor']) && (!$summary || $summary->user_id !== $request->user()->id)) {
            abort(403);
        }

        $media->delete();
        return response()->json(['message' => 'media deleted successfully']);
    }

    // ===== المراجعة (للمحرر/المدير فقط) =====
    public function pending(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'You are not allowed to review media summaries.');
        }

        $summaries = MediaSummary::with(['translations', 'author', 'category.translations', 'tags.translations'])
            ->where('status', ContentStatus::PENDING->value)
            ->latest()
            ->paginate(10);

        $supportedLocales = LaravelLocalization::getSupportedLocales();

        return view('admin.media_summaries.pending', compact('summaries', 'supportedLocales'));
    }

    public function approve(Request $request, int $id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'You are not allowed to approve media summaries.');
        }

        $summary = MediaSummary::findOrFail($id);
        $summary->update(['status' => ContentStatus::PUBLISHED->value]);

        $this->dispatchReadyTranslationsForSummary($summary);

        return redirect()->route('admin.media-summaries.pending')
            ->with('success', 'Media summary approved and published successfully.');
    }

    public function reject(Request $request, int $id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'You are not allowed to reject media summaries.');
        }

        $summary = MediaSummary::findOrFail($id);
        $summary->update(['status' => ContentStatus::DRAFT->value]);

        return redirect()->route('admin.media-summaries.pending')
            ->with('success', 'Media summary rejected and moved back to draft.');
    }

    public function pendingTranslations(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بمراجعة ترجمات ملخصات الوسائط.');
        }

        $translations = MediaSummaryTranslation::with(['mediaSummary', 'author'])
            ->whereIn('status', [
                ContentStatus::PENDING->value,
                ContentStatus::REJECTED->value,
            ])
            ->latest()
            ->paginate(15);

        return view('admin.media_summaries.pending-translations', compact('translations'));
    }

    public function approveTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك باعتماد ترجمات ملخصات الوسائط.');
        }

        $translation = MediaSummaryTranslation::with('mediaSummary')->findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::PUBLISHED->value,
            'rejection_reason' => null,
        ]);

        if ($translation->mediaSummary) {
            $this->dispatchReadyTranslationsForSummary($translation->mediaSummary);
        }

        return back()->with('success', 'تم اعتماد ونشر ترجمة ملخص الوسائط بنجاح.');
    }

    public function rejectTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك برفض ترجمات ملخصات الوسائط.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $translation = MediaSummaryTranslation::findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::REJECTED->value,
            'rejection_reason' => isset($validated['rejection_reason'])
                ? trim($validated['rejection_reason'])
                : null,
        ]);

        return back()->with('success', 'تم رفض ترجمة ملخص الوسائط وحفظ السبب.');
    }

    private function sanitizeStatusForUser(Request $request, ?string $status, string $fallback): string
    {
        $canModerate = $request->user()?->hasRole(['super-admin', 'editor']) ?? false;
        $value = $status ?: $fallback;

        if ($canModerate) {
            return $value;
        }

        return in_array($value, [ContentStatus::DRAFT->value, ContentStatus::PENDING->value], true)
            ? $value
            : ContentStatus::PENDING->value;
    }

    private function dispatchReadyTranslationsForSummary(MediaSummary $summary): void
    {
        $summaryStatus = $summary->status instanceof ContentStatus
            ? $summary->status
            : ContentStatus::tryFrom((string) $summary->status);

        if ($summaryStatus !== ContentStatus::PUBLISHED) {
            return;
        }

        $summary->loadMissing('translations');

        foreach ($summary->translations as $translation) {
            $translationStatus = $translation->status instanceof ContentStatus
                ? $translation->status
                : ContentStatus::tryFrom((string) $translation->status);

            if ($translationStatus === ContentStatus::PUBLISHED && is_null($translation->notification_sent_at)) {
                app(ContentNotificationDispatcher::class)->dispatchIfReady(
                    translation: $translation,
                    contentType: 'media',
                    translationTable: 'media_summary_translations',
                    parentRelation: 'mediaSummary',
                    parentTable: 'media_summaries',
                    parentForeignKey: 'media_summary_id',
                );
            }
        }
    }
}
