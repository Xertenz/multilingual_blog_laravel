<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class ProfileController extends Controller
{
    public function savedItems(Request $request)
    {
        $user = auth()->user();
        $type = $request->query('type', 'all');
        $allowedTypes = ['article', 'book', 'game', 'media_summary'];

        if (!in_array($type, array_merge(['all'], $allowedTypes), true)) {
            $type = 'all';
        }

        $items = collect();

        if ($type === 'all' || $type === 'article') {
            $articles = $user->savedArticles()
                ->with(['translations', 'category.translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapSavedModel($model, 'article'));

            $items = $items->concat($articles);
        }

        if ($type === 'all' || $type === 'book') {
            $books = $user->savedBooks()
                ->with(['translations', 'author', 'category.translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapSavedModel($model, 'book'));

            $items = $items->concat($books);
        }

        if ($type === 'all' || $type === 'game') {
            $games = $user->savedGames()
                ->with(['translations', 'category.translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapSavedModel($model, 'game'));

            $items = $items->concat($games);
        }

        if ($type === 'all' || $type === 'media_summary') {
            $mediaSummaries = $user->savedMediaSummaries()
                ->with(['translations', 'category.translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapSavedModel($model, 'media_summary'));

            $items = $items->concat($mediaSummaries);
        }

        $sorted = $items->sortByDesc(function (array $entry) {
            return optional($entry['saved_at'])->timestamp ?? 0;
        })->values();

        $perPage = 12;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $sorted->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $savedItems = new LengthAwarePaginator(
            $currentItems,
            $sorted->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $userLocale = LaravelLocalization::getCurrentLocale()
            ?? ($user->locale ?? app()->getLocale());

        return view('profile.saved-items', [
            'savedItems' => $savedItems,
            'activeType' => $type,
            'userLocale' => $userLocale,
        ]);
    }

    private function wrapSavedModel($model, string $type): array
    {
        return [
            'type' => $type,
            'model' => $model,
            'saved_at' => $model->pivot->created_at ?? $model->created_at,
        ];
    }

    public function following(Request $request)
    {
        $user = auth()->user();
        $type = $request->query('type', 'all');
        $allowedTypes = [
            'author',
            'article_category',
            'article_tag',
            'book_category',
            'book_tag',
            'game_category',
            'game_tag',
            'media_summary_category',
            'media_summary_tag',
        ];

        if (!in_array($type, array_merge(['all'], $allowedTypes), true)) {
            $type = 'all';
        }

        $items = collect();

        if ($type === 'all' || $type === 'author') {
            $authors = $user->followingAuthors()
                ->with(['media'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'author'));

            $items = $items->concat($authors);
        }

        if ($type === 'all' || $type === 'article_category') {
            $articleCategories = $user->followedArticleCategories()
                ->with(['translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'article_category'));

            $items = $items->concat($articleCategories);
        }

        if ($type === 'all' || $type === 'article_tag') {
            $articleTags = $user->followedArticleTags()
                ->with(['translations'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'article_tag'));

            $items = $items->concat($articleTags);
        }

        if ($type === 'all' || $type === 'book_category') {
            $bookCategories = $user->followedBookCategories()
                ->with(['translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'book_category'));

            $items = $items->concat($bookCategories);
        }

        if ($type === 'all' || $type === 'book_tag') {
            $bookTags = $user->followedBookTags()
                ->with(['translations'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'book_tag'));

            $items = $items->concat($bookTags);
        }

        if ($type === 'all' || $type === 'game_category') {
            $gameCategories = $user->followedGameCategories()
                ->with(['translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'game_category'));

            $items = $items->concat($gameCategories);
        }

        if ($type === 'all' || $type === 'game_tag') {
            $gameTags = $user->followedGameTags()
                ->with(['translations'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'game_tag'));

            $items = $items->concat($gameTags);
        }

        if ($type === 'all' || $type === 'media_summary_category') {
            $mediaSummaryCategories = $user->followedMediaSummaryCategories()
                ->with(['translations', 'media'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'media_summary_category'));

            $items = $items->concat($mediaSummaryCategories);
        }

        if ($type === 'all' || $type === 'media_summary_tag') {
            $mediaSummaryTags = $user->followedMediaSummaryTags()
                ->with(['translations'])
                ->get()
                ->map(fn($model) => $this->wrapFollowModel($model, 'media_summary_tag'));

            $items = $items->concat($mediaSummaryTags);
        }

        $sorted = $items->sortByDesc(function (array $entry) {
            return optional($entry['followed_at'])->timestamp ?? 0;
        })->values();

        $perPage = 12;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $sorted->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $followingItems = new LengthAwarePaginator(
            $currentItems,
            $sorted->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $userLocale = LaravelLocalization::getCurrentLocale()
            ?? ($user->locale ?? app()->getLocale());

        return view('profile.following', [
            'followingItems' => $followingItems,
            'activeType' => $type,
            'userLocale' => $userLocale,
        ]);
    }

    private function wrapFollowModel($model, string $type): array
    {
        return [
            'type' => $type,
            'model' => $model,
            'followed_at' => $model->pivot->created_at ?? $model->created_at,
        ];
    }

    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        return view('profile.edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = $request->user();
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($request->hasFile('avatar')) {
            $user->clearMediaCollection('avatar_imgs');
            $user->addMediaFromRequest('avatar')->toMediaCollection('avatar_imgs');
        }

        $socialLinks = collect($validated['social_links'] ?? [])
            ->map(fn($url) => is_string($url) ? trim($url) : null)
            ->filter(fn($url) => !empty($url))
            ->all();

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => $validated['bio'] ?? null,
                'location' => $validated['location'] ?? null,
                'website' => $validated['website'] ?? null,
                'social_links' => !empty($socialLinks) ? $socialLinks : null,
            ]
        );

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated')
            ->with('success', __('Profile updated successfully.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
