<?php

namespace App\Livewire;

use App\Enums\SuggestionStatus;
use App\Livewire\Concerns\GuardsMemberActions;
use App\Models\Suggestion;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Suggestions extends Component
{
    use GuardsMemberActions;
    use WithPagination;

    public $title = '';
    public $description = '';
    public ?int $editingSuggestionId = null;

    public $filter = 'popular';
    public string $selectedLocale;
    public $mySuggestionsOnly = false;
    public $showModal = false;

    protected function rules(): array
    {
        return [
            'title'       => 'required|string|min:5|max:150',
            'description' => 'nullable|string|max:1000',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'title'       => __('pages/suggestions/index.field_title'),
            'description' => __('pages/suggestions/index.field_description'),
        ];
    }

    public function mount()
    {
        $this->selectedLocale = LaravelLocalization::getCurrentLocale();
    }

    public function updatingFilter()
    {
        $this->resetPage();
    }

    public function updatingSelectedLocale()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned()) {
            return;
        }

        $this->resetValidation();
        $this->reset(['title', 'description', 'editingSuggestionId']);
        $this->showModal = true;
    }

    public function openEditModal(int $suggestionId)
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned()) {
            return;
        }

        $suggestion = Suggestion::findOrFail($suggestionId);

        if ($suggestion->user_id !== Auth::id() || $suggestion->status !== SuggestionStatus::PENDING) {
            return;
        }

        $this->resetValidation();
        $this->editingSuggestionId = $suggestion->id;
        $this->title = $suggestion->title;
        $this->description = $suggestion->description ?? '';
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->resetValidation();
        $this->reset(['title', 'description', 'editingSuggestionId', 'showModal']);
    }

    public function toggleVote(int $suggestionId)
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned()) {
            return;
        }

        if (! $this->hitRateLimit('suggestions-vote', 40, 60)) {
            return;
        }

        $suggestion = Suggestion::findOrFail($suggestionId);
        $suggestion->votes()->toggle(Auth::id());
    }

    public function saveSuggestion()
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned()) {
            return;
        }

        if (! $this->hitRateLimit('suggestions-write', 15, 60)) {
            return;
        }

        $this->title = $this->cleanText($this->title);
        $this->description = $this->cleanBody($this->description);

        $this->validate();

        $formattedDescription = $this->description !== '' ? $this->description : null;
        $formattedTitle = $this->title;

        if ($this->editingSuggestionId !== null) {
            $suggestion = Suggestion::findOrFail($this->editingSuggestionId);

            if ($suggestion->user_id !== Auth::id() || $suggestion->status !== SuggestionStatus::PENDING) {
                $this->closeModal();
                return;
            }

            $suggestion->update([
                'title'       => $formattedTitle,
                'description' => $formattedDescription,
            ]);
            $this->closeModal();

            $this->dispatch('swal', [
                'icon'  => 'success',
                'title' => __('pages/suggestions/index.updated_title'),
                'text'  => __('pages/suggestions/index.updated_text'),
            ]);

            return;
        }

        Suggestion::create([
            'user_id'     => Auth::id(),
            'type'        => 'article',
            'locale'      => app()->getLocale(),
            'title'       => $formattedTitle,
            'description' => $formattedDescription,
            'status'      => SuggestionStatus::PENDING->value,
        ]);
        $this->closeModal();

        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => __('pages/suggestions/index.submitted_title'),
            'text'  => __('pages/suggestions/index.submitted_text'),
        ]);
    }

    public function deleteSuggestion(int $suggestionId)
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned()) {
            return;
        }

        if (! $this->hitRateLimit('suggestions-delete', 20, 60)) {
            return;
        }

        $suggestion = Suggestion::findOrFail($suggestionId);

        if ($suggestion->user_id !== Auth::id() || $suggestion->status !== SuggestionStatus::PENDING) {
            return;
        }

        if ($this->editingSuggestionId === $suggestion->id) {
            $this->closeModal();
        }

        $suggestion->delete();
        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => __('pages/suggestions/index.deleted_title'),
            'text'  => __('pages/suggestions/index.deleted_text'),
        ]);
    }

    public function render()
    {
        $query = Suggestion::query()
            ->with(['author', 'votes'])
            ->withCount('votes');

        if ($this->mySuggestionsOnly && Auth::check()) {
            $query->where('user_id', Auth::id());
        }

        if ($this->selectedLocale !== 'all') {
            $query->where('locale', $this->selectedLocale);
        }

        if ($this->filter === 'popular') {
            $query->orderBy('votes_count', 'desc')->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $suggestions = $query->paginate(10);

        return view('livewire.suggestions', [
            'suggestions' => $suggestions,
            'locales'     => LaravelLocalization::getSupportedLocales(),
        ]);
    }
}
