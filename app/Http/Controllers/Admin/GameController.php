<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\GameTranslation;
use App\Models\Tag;
use App\Services\ContentNotificationDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with(['translations', 'author', 'category.translations'])
            ->withCount(['media as content_imgs_count' => function ($q) {
                $q->where('collection_name', 'content_imgs');
            }])
            ->latest()
            ->paginate(10);

        $supportedLocales = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales();

        return view('admin.games.index', compact('games', 'supportedLocales'));
    }

    public function create(Request $request)
    {
        $cats = Category::where('section', 'game')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with('translations')
            ->get();

        $tags = Tag::where('section', 'game')
            ->with('translations')
            ->get();

        return view('admin.games.create', compact('cats', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where(fn($q) => $q->where('section', 'game')->where('is_active', true)),
            ],
            'label'          => 'required|string|unique:games,label',
            'published_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'developer'      => 'nullable|string|max:255',
            'status'         => ['sometimes', new Enum(ContentStatus::class)],
            'featured_img'   => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'tags'           => 'nullable|array',
            'tags.*'         => [
                'integer',
                Rule::exists('tags', 'id')->where(fn($q) => $q->where('section', 'game')),
            ],
        ]);

        $status = $this->sanitizeStatusForUser(
            $request,
            $request->input('status'),
            ContentStatus::DRAFT->value
        );

        $game = Game::create([
            'category_id'    => (int) $request->category_id,
            'user_id'        => Auth::id(),
            'label'          => trim($request->label),
            'published_year' => $request->published_year,
            'developer'      => $request->developer,
            'status'         => $status,
        ]);

        if ($request->has('tags')) {
            $game->tags()->sync($request->tags ?? []);
        }

        if ($request->hasFile('featured_img')) {
            $file = $request->file('featured_img');
            $fileName = uniqid() . '.' . strtolower($file->getClientOriginalExtension());

            $game->addMedia($file)
                ->usingFileName($fileName)
                ->withResponsiveImages()
                ->toMediaCollection('cover_imgs');
        }

        $this->dispatchReadyTranslationsForGame($game);

        return redirect()->route('admin.games.index')->with('success', 'Game Created Successfully.');
    }

    public function edit(Request $request, int $id)
    {
        $game = Game::with('category', 'tags')->findOrFail($id);

        if (!$request->user()->hasRole(['super-admin', 'editor']) && $game->user_id !== $request->user()->id) {
            abort(403);
        }

        $cats = Category::where('section', 'game')
            ->where(function ($query) use ($game) {
                $query->where('is_active', true)
                    ->orWhere('id', $game->category_id);
            })
            ->orderBy('sort_order')
            ->with('translations')
            ->get();

        $tags = Tag::where('section', 'game')
            ->with('translations')
            ->get();

        return view('admin.games.edit', compact('game', 'cats', 'tags'));
    }

    public function update(Request $request, int $id)
    {
        $game = Game::findOrFail($id);

        if (!$request->user()->hasRole(['super-admin', 'editor']) && $game->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(fn($q) => $q->where('section', 'game')),
            ],
            'label'          => ['required', 'string', Rule::unique('games', 'label')->ignore($id)],
            'published_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'developer'      => 'nullable|string|max:255',
            'status'         => ['sometimes', new Enum(ContentStatus::class)],
            'featured_img'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'tags'           => 'nullable|array',
            'tags.*'         => [
                'integer',
                Rule::exists('tags', 'id')->where(fn($q) => $q->where('section', 'game')),
            ],
        ]);

        $canModerate = $request->user()->hasRole(['super-admin', 'editor']);
        $currentStatus = $game->status instanceof ContentStatus
            ? $game->status->value
            : (string) ($game->status ?? ContentStatus::DRAFT->value);

        $writerCanToggleStatus = in_array($currentStatus, [
            ContentStatus::DRAFT->value,
            ContentStatus::PENDING->value,
        ], true);

        $status = ($canModerate || $writerCanToggleStatus)
            ? $this->sanitizeStatusForUser($request, $request->input('status'), $currentStatus)
            : $currentStatus;

        $game->update([
            'category_id'    => (int) $request->category_id,
            'label'          => trim($request->label),
            'published_year' => $request->published_year,
            'developer'      => $request->developer,
            'status'         => $status,
        ]);

        if ($request->hasFile('featured_img')) {
            if ($game->hasMedia('cover_imgs')) {
                $game->clearMediaCollection('cover_imgs');
            }
            $file = $request->file('featured_img');
            $fileName = uniqid() . '.' . strtolower($file->getClientOriginalExtension());

            $game->addMedia($file)
                ->usingFileName($fileName)
                ->withResponsiveImages()
                ->toMediaCollection('cover_imgs');
        }

        $game->tags()->sync($request->input('tags', []));

        $game->refresh();
        $this->dispatchReadyTranslationsForGame($game);

        return redirect()->route('admin.games.index')->with('success', 'Game Updated Successfully.');
    }

    public function destroy(Request $request, int $id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403);
        }

        $game = Game::findOrFail($id);
        $game->clearMediaCollection('cover_imgs');
        $game->clearMediaCollection('content_imgs');
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game Deleted Successfully.');
    }

    public function uploadContentImg(Request $request)
    {
        $request->validate([
            'game_id'     => 'required|numeric|exists:games,id',
            'content_img' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
        ]);

        $game = Game::findOrFail($request->game_id);
        if (!$request->user()->hasRole(['super-admin', 'editor']) && $game->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($request->hasFile('content_img')) {
            $file = $request->file('content_img');
            $fileName = uniqid() . '.' . strtolower($file->getClientOriginalExtension());

            $game->addMedia($file)
                ->usingFileName($fileName)
                ->withResponsiveImages()
                ->toMediaCollection('content_imgs');
        }

        return response()->json(['content_imgs' => $game->getMedia('content_imgs')]);
    }

    public function getGameContentImgs(Request $request)
    {
        $game = Game::findOrFail($request->game_id);
        if (!$request->user()->hasRole(['super-admin', 'editor']) && $game->user_id !== $request->user()->id) {
            abort(403);
        }

        return response()->json($game->getMedia('content_imgs')->all());
    }

    public function deleteContentImg(Request $request)
    {
        $content_img = Media::find($request->content_img_id);
        if (!$content_img) {
            return response()->json(['error' => 'error in delete media'], 400);
        }

        $game = $content_img->model instanceof Game ? $content_img->model : null;
        if (!$request->user()->hasRole(['super-admin', 'editor']) && (!$game || $game->user_id !== $request->user()->id)) {
            abort(403);
        }

        $content_img->delete();
        return response()->json(['message' => 'media deleted successfully']);
    }

    public function pending(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403);
        }

        $games = Game::with(['translations', 'author'])
            ->where('status', ContentStatus::PENDING->value)
            ->latest()
            ->paginate(10);

        return view('admin.games.pending', compact('games'));
    }

    public function approve(Request $request, int $id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403);
        }

        $game = Game::findOrFail($id);
        $game->update(['status' => ContentStatus::PUBLISHED->value]);

        $this->dispatchReadyTranslationsForGame($game);

        return redirect()->route('admin.games.pending')
            ->with('success', 'Game approved and published successfully.');
    }

    public function reject(Request $request, int $id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403);
        }

        $game = Game::findOrFail($id);
        $game->update(['status' => ContentStatus::DRAFT->value]);

        return redirect()->route('admin.games.pending')
            ->with('success', 'Game rejected and moved back to draft.');
    }

    public function pendingTranslations(Request $request)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403);
        }

        $translations = GameTranslation::with(['game', 'author'])
            ->whereIn('status', [
                ContentStatus::PENDING->value,
                ContentStatus::REJECTED->value,
            ])
            ->latest()
            ->paginate(15);

        return view('admin.games.pending-translations', compact('translations'));
    }

    public function approveTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403);
        }

        $translation = GameTranslation::with('game')->findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::PUBLISHED->value,
            'rejection_reason' => null,
        ]);

        if ($translation->game) {
            $this->dispatchReadyTranslationsForGame($translation->game);
        }

        return back()->with('success', 'Game translation approved and published successfully.');
    }

    public function rejectTranslation(Request $request, int $translation_id)
    {
        if (!$request->user()->hasRole(['super-admin', 'editor'])) {
            abort(403);
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $translation = GameTranslation::findOrFail($translation_id);
        $translation->update([
            'status' => ContentStatus::REJECTED->value,
            'rejection_reason' => isset($validated['rejection_reason'])
                ? trim($validated['rejection_reason'])
                : null,
        ]);

        return back()->with('success', 'Game translation rejected.');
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

    private function dispatchReadyTranslationsForGame(Game $game): void
    {
        $gameStatus = $game->status instanceof ContentStatus
            ? $game->status
            : ContentStatus::tryFrom((string) $game->status);

        if ($gameStatus !== ContentStatus::PUBLISHED) {
            return;
        }

        $game->loadMissing('translations');

        foreach ($game->translations as $translation) {
            $translationStatus = $translation->status instanceof ContentStatus
                ? $translation->status
                : ContentStatus::tryFrom((string) $translation->status);

            if ($translationStatus === ContentStatus::PUBLISHED && is_null($translation->notification_sent_at)) {
                app(ContentNotificationDispatcher::class)->dispatchIfReady(
                    translation: $translation,
                    contentType: 'game',
                    translationTable: 'game_translations',
                    parentRelation: 'game',
                    parentTable: 'games',
                    parentForeignKey: 'game_id',
                );
            }
        }
    }
}
