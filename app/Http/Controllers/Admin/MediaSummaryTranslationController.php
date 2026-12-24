<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\MediaSummary;
use App\Models\MediaSummaryTranslation;
use App\Services\ContentNotificationDispatcher;
use App\Traits\SanitizesFaqs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class MediaSummaryTranslationController extends Controller
{
    use SanitizesFaqs;

    public function create(Request $request, int $media_summary_id)
    {
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403, 'You are not allowed to access this page.');
        }

        $mediaSummary = MediaSummary::with('translations')->findOrFail($media_summary_id);
        $summary_content_imgs = $mediaSummary->getMedia('content_imgs');
        $selectedLocale = $request->query('locale');

        return view('admin.media_summaries.create-trans', compact(
            'mediaSummary',
            'media_summary_id',
            'summary_content_imgs',
            'selectedLocale'
        ));
    }

    public function store(Request $request)
    {
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403, 'You are not allowed to create a new translation.');
        }

        $slugSource = trim((string) $request->input('slug')) !== '' ? $request->input('slug') : $request->input('title');
        $finalSlug = (string) Str::of($slugSource)->slug('-');
        $request->merge(['slug' => $finalSlug]);

        $supportedLocales = implode(',', LaravelLocalization::getSupportedLanguagesKeys());

        $request->validate([
            'media_summary_id' => 'required|integer|exists:media_summaries,id',
            'locale' => [
                'required',
                'string',
                'in:' . $supportedLocales,
                Rule::unique('media_summary_translations', 'locale')->where(function ($query) use ($request) {
                    return $query->where('media_summary_id', (int) $request->media_summary_id);
                }),
            ],
            'slug' => [
                'required',
                'string',
                Rule::unique('media_summary_translations', 'slug')->where(function ($query) use ($request) {
                    return $query->where('locale', $request->locale);
                }),
            ],
            'title' => 'required|string|min:3',
            'synopsis' => 'nullable|string',
            'review_analysis' => 'nullable|string',
            'meta_title' => 'required|string|min:3',
            'meta_description' => 'required|string|min:20',
            'status' => ['sometimes', new Enum(ContentStatus::class)],
            'rejection_reason' => 'nullable|string|max:1000',

            'faqs'            => 'nullable|array',
            'faqs.*.question' => 'nullable|string|max:500|required_with:faqs.*.answer',
            'faqs.*.answer'   => 'nullable|string|max:5000|required_with:faqs.*.question',
        ]);

        $canModerate = $request->user()->hasRole(['super-admin', 'editor']);
        $status = $this->sanitizeStatusForUser(
            $request,
            $request->input('status'),
            ContentStatus::DRAFT->value
        );
        $rejectionReason = ($canModerate && $status === ContentStatus::REJECTED->value)
            ? (filled($request->input('rejection_reason')) ? trim($request->input('rejection_reason')) : null)
            : null;

        try {
            $cleanFaqs = $this->sanitizeFaqs($request->input('faqs', []));

            $trans = MediaSummaryTranslation::create([
                'media_summary_id' => (int) $request->media_summary_id,
                'user_id' => Auth::id(),
                'locale' => $request->locale,
                'title' => trim($request->title),
                'slug' => $finalSlug,
                'synopsis' => $request->filled('synopsis') ? trim($request->synopsis) : null,
                'review_analysis' => $request->filled('review_analysis') ? trim($request->review_analysis) : null,
                'meta_title' => trim($request->meta_title),
                'meta_description' => trim($request->meta_description),
                'status' => $status,
                'rejection_reason' => $rejectionReason,
                'faqs' => $cleanFaqs ?: null,
                'views' => 0,
            ]);

            $this->dispatchIfParentPublished($trans);

            return to_route('admin.media-summaries.index')
                ->with('success', 'Media Translation Added Successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to add translation: ' . $e->getMessage());
        }
    }

    public function edit(Request $request, int $id)
    {
        $trans = MediaSummaryTranslation::with('mediaSummary.media')->findOrFail($id);
        $mediaSummary = $trans->mediaSummary;

        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }
        if (!$request->user()->hasRole(['super-admin', 'editor']) && $trans->user_id !== $request->user()->id) {
            abort(403);
        }

        $summary_content_imgs = $mediaSummary->getMedia('content_imgs');

        return view('admin.media_summaries.edit-trans', compact('trans', 'mediaSummary', 'summary_content_imgs'));
    }

    public function update(Request $request, int $id)
    {
        $trans = MediaSummaryTranslation::findOrFail($id);

        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }
        if (!$request->user()->hasRole(['super-admin', 'editor']) && $trans->user_id !== $request->user()->id) {
            abort(403);
        }

        $slugSource = trim((string) $request->input('slug')) !== '' ? $request->input('slug') : $request->input('title');
        $finalSlug = (string) Str::of($slugSource)->slug('-');
        $request->merge(['slug' => $finalSlug]);

        $supportedLocales = implode(',', LaravelLocalization::getSupportedLanguagesKeys());

        $request->validate([
            'locale' => [
                'required',
                'string',
                'in:' . $supportedLocales,
                Rule::unique('media_summary_translations', 'locale')->where(function ($query) use ($trans) {
                    return $query->where('media_summary_id', $trans->media_summary_id);
                })->ignore($id),
            ],
            'slug' => [
                'required',
                'string',
                Rule::unique('media_summary_translations', 'slug')->where(function ($query) use ($request) {
                    return $query->where('locale', $request->locale);
                })->ignore($id),
            ],
            'title' => 'required|string|min:3',
            'synopsis' => 'nullable|string',
            'review_analysis' => 'nullable|string',
            'meta_title' => 'required|string|min:3',
            'meta_description' => 'required|string|min:20',
            'status' => ['sometimes', new Enum(ContentStatus::class)],
            'rejection_reason' => 'nullable|string|max:1000',

            'faqs'            => 'nullable|array',
            'faqs.*.question' => 'nullable|string|max:500|required_with:faqs.*.answer',
            'faqs.*.answer'   => 'nullable|string|max:5000|required_with:faqs.*.question',
        ]);

        $canModerate = $request->user()->hasRole(['super-admin', 'editor']);
        $currentStatus = $trans->status instanceof ContentStatus
            ? $trans->status->value
            : (string) ($trans->status ?? ContentStatus::DRAFT->value);

        $writerCanToggleStatus = in_array($currentStatus, [
            ContentStatus::DRAFT->value,
            ContentStatus::PENDING->value,
        ], true);

        $status = ($canModerate || $writerCanToggleStatus)
            ? $this->sanitizeStatusForUser($request, $request->input('status'), $currentStatus)
            : $currentStatus;

        $rejectionReason = $canModerate
            ? ($status === ContentStatus::REJECTED->value
                ? (filled($request->input('rejection_reason')) ? trim($request->input('rejection_reason')) : null)
                : null)
            : $trans->rejection_reason;

        try {
            $cleanFaqs = $this->sanitizeFaqs($request->input('faqs', []));

            $trans->update([
                'locale' => $request->locale,
                'title' => trim($request->title),
                'slug' => $finalSlug,
                'synopsis' => $request->filled('synopsis') ? trim($request->synopsis) : null,
                'review_analysis' => $request->filled('review_analysis') ? trim($request->review_analysis) : null,
                'meta_title' => trim($request->meta_title),
                'meta_description' => trim($request->meta_description),
                'status' => $status,
                'rejection_reason' => $rejectionReason,
                'faqs' => $cleanFaqs ?: null,
            ]);

            $trans->refresh();
            $this->dispatchIfParentPublished($trans);

            return to_route('admin.media-summaries.index')
                ->with('success', 'Media Translation Updated Successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to update translation: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, int $id)
    {
        $trans = MediaSummaryTranslation::findOrFail($id);

        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }
        if (!$request->user()->hasRole(['super-admin', 'editor']) && $trans->user_id !== $request->user()->id) {
            abort(403);
        }

        $trans->delete();
        return to_route('admin.media-summaries.index')
            ->with('success', 'Media Translation Deleted Successfully.');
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

    private function dispatchIfParentPublished(MediaSummaryTranslation $trans): void
    {
        $trans->loadMissing('mediaSummary');
        $parentStatus = $trans->mediaSummary?->status instanceof ContentStatus
            ? $trans->mediaSummary->status
            : ContentStatus::tryFrom((string) ($trans->mediaSummary?->status ?? ''));

        if ($parentStatus !== ContentStatus::PUBLISHED) {
            return;
        }

        $transStatus = $trans->status instanceof ContentStatus
            ? $trans->status
            : ContentStatus::tryFrom((string) $trans->status);

        if ($transStatus === ContentStatus::PUBLISHED && is_null($trans->notification_sent_at)) {
            app(ContentNotificationDispatcher::class)->dispatchIfReady(
                translation: $trans,
                contentType: 'media',
                translationTable: 'media_summary_translations',
                parentRelation: 'mediaSummary',
                parentTable: 'media_summaries',
                parentForeignKey: 'media_summary_id',
            );
        }
    }
}
