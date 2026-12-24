<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameTranslation;
use App\Services\ContentNotificationDispatcher;
use App\Traits\SanitizesFaqs;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class GameTranslationController extends Controller
{
    use SanitizesFaqs;

    public function create(Request $request, int $game_id)
    {
        $game = Game::with('translations')->findOrFail($game_id);
        $game_content_imgs = $game->getMedia('content_imgs');

        $supportedLocales = LaravelLocalization::getSupportedLocales();
        $existingLocales = $game->translations->pluck('locale')->toArray();
        $selectedLocale = $request->query('locale');

        return view('admin.games.create-trans', compact(
            'game_id',
            'game',
            'game_content_imgs',
            'supportedLocales',
            'existingLocales',
            'selectedLocale'
        ));
    }

    public function store(Request $request)
    {
        $supportedLocales = implode(',', LaravelLocalization::getSupportedLanguagesKeys());

        $request->validate([
            'game_id'          => 'required|numeric|exists:games,id',
            'locale'           => [
                'required',
                'in:' . $supportedLocales,
                Rule::unique('game_translations', 'locale')->where(fn($q) => $q->where('game_id', (int) $request->game_id))
            ],
            'slug'             => [
                'required',
                'string',
                Rule::unique('game_translations', 'slug')->where(fn($q) => $q->where('locale', $request->locale))
            ],
            'title'            => 'required|string|min:3',
            'content'          => 'required|string|min:20',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status'           => ['sometimes', new Enum(ContentStatus::class)],
            'rejection_reason' => 'nullable|string|max:1000',
            'affiliate_url'    => 'nullable|url',
            'price'            => 'nullable|numeric|min:0',
            'currency'         => 'nullable|string|max:10',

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

        $slugSource = trim((string) $request->input('slug')) !== '' ? $request->input('slug') : $request->input('title');
        $finalSlug = (string) Str::of($slugSource)->slug('-');
        $request->merge(['slug' => $finalSlug]);

        $cleanFaqs = $this->sanitizeFaqs($request->input('faqs', []));

        $game_trans = GameTranslation::create([
            'game_id'          => (int) $request->game_id,
            'user_id'          => $request->user()->id,
            'locale'           => $request->locale,
            'slug'             => trim($request->slug),
            'title'            => trim($request->title),
            'content'          => trim($request->content),
            'meta_title'       => trim($request->meta_title ?? $request->title),
            'meta_description' => trim($request->meta_description ?? Str::limit(preg_replace('/\s+/', ' ', strip_tags($request->content)), 150)),
            'status'           => $status,
            'rejection_reason' => $rejectionReason,
            'affiliate_url'    => $request->affiliate_url,
            'price'            => $request->price,
            'currency'         => $request->currency ?? 'USD',
            'faqs'             => $cleanFaqs ?: null,
        ]);

        $this->dispatchIfParentPublished($game_trans);

        return redirect()->route('admin.games.index')->with('success', 'Game Translation Added Successfully.');
    }

    public function edit(Request $request, int $id)
    {
        $game_trans = GameTranslation::with('game')->findOrFail($id);
        $game = $game_trans->game;

        if (!$request->user()->hasRole(['super-admin', 'editor']) && $game_trans->user_id !== $request->user()->id) {
            abort(403, 'غير مسموح لك بتعديل ترجمة لم تقم بإنشائها.');
        }

        $game_content_imgs = $game->getMedia('content_imgs');
        return view('admin.games.edit-trans', compact('game_trans', 'game', 'game_content_imgs'));
    }

    public function update(Request $request, int $id)
    {
        $game_trans = GameTranslation::findOrFail($id);

        if (!$request->user()->hasRole(['super-admin', 'editor']) && $game_trans->user_id !== $request->user()->id) {
            abort(403, 'غير مسموح لك بتحديث ترجمة لم تقم بإنشائها.');
        }

        $supportedLocales = implode(',', LaravelLocalization::getSupportedLanguagesKeys());

        $request->validate([
            'game_id'          => 'required|numeric|exists:games,id',
            'locale'           => [
                'required',
                'in:' . $supportedLocales,
                Rule::unique('game_translations')->where(fn($q) => $q->where('game_id', (int) $request->game_id))->ignore($id)
            ],
            'slug'             => [
                'required',
                'string',
                Rule::unique('game_translations')->where(fn($q) => $q->where('locale', $request->locale))->ignore($id)
            ],
            'title'            => 'required|string|min:3',
            'content'          => 'required|string|min:20',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status'           => ['sometimes', new Enum(ContentStatus::class)],
            'rejection_reason' => 'nullable|string|max:1000',
            'affiliate_url'    => 'nullable|url',
            'price'            => 'nullable|numeric|min:0',
            'currency'         => 'nullable|string|max:10',

            'faqs'            => 'nullable|array',
            'faqs.*.question' => 'nullable|string|max:500|required_with:faqs.*.answer',
            'faqs.*.answer'   => 'nullable|string|max:5000|required_with:faqs.*.question',
        ]);

        $canModerate = $request->user()->hasRole(['super-admin', 'editor']);
        $currentStatus = $game_trans->status instanceof ContentStatus
            ? $game_trans->status->value
            : (string) ($game_trans->status ?? ContentStatus::DRAFT->value);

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
            : $game_trans->rejection_reason;

        $slugSource = trim((string) $request->input('slug')) !== '' ? $request->input('slug') : $request->input('title');
        $finalSlug = (string) Str::of($slugSource)->slug('-');
        $request->merge(['slug' => $finalSlug]);

        $cleanFaqs = $this->sanitizeFaqs($request->input('faqs', []));

        $game_trans->update([
            'locale'           => $request->locale,
            'slug'             => trim($request->slug),
            'title'            => trim($request->title),
            'content'          => trim($request->content),
            'meta_title'       => trim($request->meta_title ?? $request->title),
            'meta_description' => trim($request->meta_description ?? Str::limit(preg_replace('/\s+/', ' ', strip_tags($request->content)), 150)),
            'status'           => $status,
            'rejection_reason' => $rejectionReason,
            'affiliate_url'    => $request->affiliate_url,
            'price'            => $request->price,
            'currency'         => $request->currency ?? 'USD',
            'faqs'             => $cleanFaqs ?: null,
        ]);

        $game_trans->refresh();
        $this->dispatchIfParentPublished($game_trans);

        return redirect()->route('admin.games.index')->with('success', 'Game Translation Updated Successfully.');
    }

    public function destroy(Request $request, int $id)
    {
        if (!$request->user() || !$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403, 'غير مسموح لك بحذف الترجمات.');
        }

        $game_trans = GameTranslation::findOrFail($id);
        $game_trans->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game Translation Deleted Successfully.');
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

    private function dispatchIfParentPublished(GameTranslation $trans): void
    {
        $trans->loadMissing('game');
        $parentStatus = $trans->game?->status instanceof ContentStatus
            ? $trans->game->status
            : ContentStatus::tryFrom((string) ($trans->game?->status ?? ''));

        if ($parentStatus !== ContentStatus::PUBLISHED) {
            return;
        }

        $transStatus = $trans->status instanceof ContentStatus
            ? $trans->status
            : ContentStatus::tryFrom((string) $trans->status);

        if ($transStatus === ContentStatus::PUBLISHED && is_null($trans->notification_sent_at)) {
            app(ContentNotificationDispatcher::class)->dispatchIfReady(
                translation: $trans,
                contentType: 'game',
                translationTable: 'game_translations',
                parentRelation: 'game',
                parentTable: 'games',
                parentForeignKey: 'game_id',
            );
        }
    }
}
