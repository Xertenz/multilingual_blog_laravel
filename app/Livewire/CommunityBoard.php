<?php

namespace App\Livewire;

use App\Enums\CommunityCaseStatus;
use App\Livewire\Concerns\GuardsMemberActions;
use App\Models\Category;
use App\Models\CommunityCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Livewire\Component;
use Livewire\WithPagination;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CommunityBoard extends Component
{
    use GuardsMemberActions;
    use WithPagination;

    public $category_id = '';
    public string $case_status = CommunityCaseStatus::OPEN->value;
    public $title = '';
    public $body = '';

    public $selectedCategory = '';
    public string $selectedLocale = 'all';

    public ?int $editingCaseId = null;
    public $edit_title = '';
    public $edit_category_id = '';
    public $edit_body = '';
    public string $edit_case_status = CommunityCaseStatus::OPEN->value;

    public array $locations = [];
    public array $edit_locations = [];

    public function updatingSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedLocale(): void
    {
        $this->resetPage();
    }

    public function addLocation(): void
    {
        if (count($this->locations) >= 10) {
            return;
        }

        $this->locations[] = [
            'title'       => '',
            'latitude'    => '',
            'longitude'   => '',
            'description' => '',
        ];
    }

    public function removeLocation(int $index): void
    {
        if (isset($this->locations[$index])) {
            unset($this->locations[$index]);
            $this->locations = array_values($this->locations);
        }
    }

    public function addEditLocation(): void
    {
        if (count($this->edit_locations) >= 10) {
            return;
        }

        $this->edit_locations[] = [
            'id'          => null,
            'title'       => '',
            'latitude'    => '',
            'longitude'   => '',
            'description' => '',
        ];
    }

    public function removeEditLocation(int $index): void
    {
        if (isset($this->edit_locations[$index])) {
            unset($this->edit_locations[$index]);
            $this->edit_locations = array_values($this->edit_locations);
        }
    }

    protected function rules()
    {
        $caseCategoryRule = Rule::exists('categories', 'id')
            ->where(fn($q) => $q->where('section', 'community_case')->where('is_active', true));

        return [
            'title'                   => 'required|string|max:255',
            'category_id'             => ['required', $caseCategoryRule],
            'body'                    => 'required|string|min:50|max:50000',
            'case_status'             => ['required', new Enum(CommunityCaseStatus::class)],

            'locations'               => 'nullable|array|max:10',
            'locations.*.title'       => 'nullable|string|max:255',
            'locations.*.description' => 'nullable|string|max:2000',
            'locations.*.latitude'    => 'nullable|numeric|between:-90,90|required_with:locations.*.longitude',
            'locations.*.longitude'   => 'nullable|numeric|between:-180,180|required_with:locations.*.latitude',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'title'                        => __('pages/community/board.field_title'),
            'category_id'                  => __('pages/community/board.field_category'),
            'body'                         => __('pages/community/board.field_body'),
            'case_status'                  => __('pages/community/board.field_status'),
            'edit_title'                   => __('pages/community/board.field_title'),
            'edit_category_id'             => __('pages/community/board.field_category'),
            'edit_body'                    => __('pages/community/board.field_body'),
            'edit_case_status'             => __('pages/community/board.field_status'),
            'locations.*.title'            => __('pages/community/board.field_location_title'),
            'locations.*.description'      => __('pages/community/board.field_location_notes'),
            'locations.*.latitude'         => __('pages/community/board.field_latitude'),
            'locations.*.longitude'        => __('pages/community/board.field_longitude'),
            'edit_locations.*.title'       => __('pages/community/board.field_location_title'),
            'edit_locations.*.description' => __('pages/community/board.field_location_notes'),
            'edit_locations.*.latitude'    => __('pages/community/board.field_latitude'),
            'edit_locations.*.longitude'   => __('pages/community/board.field_longitude'),
        ];
    }

    public function storeCase()
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned('error', 'pages/community/board.account_banned_flash')) {
            return;
        }

        if (! $this->hitRateLimit('community-write', 15, 60)) {
            return;
        }

        $this->title = $this->cleanText($this->title);
        $this->body = $this->cleanBody($this->body);
        $this->locations = $this->sanitizeLocationsInput($this->locations);

        $this->validate();

        $moderationStatus = Auth::user()->hasAnyRole(['super-admin', 'editor'])
            ? 'approved'
            : 'pending';

        $case = DB::transaction(function () use ($moderationStatus) {
            $case = CommunityCase::create([
                'user_id'           => Auth::id(),
                'locale'            => app()->getLocale(),
                'category_id'       => $this->category_id,
                'title'             => $this->title,
                'slug'              => (Str::slug($this->title) ?: 'case') . '-' . uniqid(),
                'body'              => $this->body,
                'moderation_status' => $moderationStatus,
                'case_status'       => $this->case_status,
            ]);

            $this->syncCaseLocations($case, $this->locations);

            return $case;
        });

        $this->reset(['title', 'category_id', 'body', 'case_status', 'locations']);
        $this->case_status = CommunityCaseStatus::OPEN->value;
        $this->locations = [];

        $message = $moderationStatus === 'approved'
            ? __('pages/community/board.case_published_success')
            : __('pages/community/board.case_submitted_pending');

        session()->flash('message', $message);
        $this->dispatch('close-case-modal');
    }

    public function openEditModal(int $caseId)
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned('error', 'pages/community/board.account_banned_flash')) {
            return;
        }

        $case = CommunityCase::with('locations.translations')->findOrFail($caseId);

        if ($case->user_id !== Auth::id() && ! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            abort(403, __('pages/community/board.unauthorized_edit'));
        }

        if ($case->moderation_status === 'rejected') {
            session()->flash('error', __('pages/community/board.cannot_edit_rejected'));
            return;
        }

        $this->edit_locations = $case->locations->map(function ($loc) {
            $t = $loc->translation;
            return [
                'id'          => $loc->id,
                'title'       => $t?->title ?? '',
                'latitude'    => $loc->latitude,
                'longitude'   => $loc->longitude,
                'description' => $t?->description ?? '',
            ];
        })->values()->all();

        $this->editingCaseId    = $case->id;
        $this->edit_title       = $case->title;
        $this->edit_category_id = $case->category_id;
        $this->edit_body        = $case->body;
        $this->edit_case_status = $case->case_status?->value ?? $case->case_status ?? CommunityCaseStatus::OPEN->value;

        $this->dispatch('open-edit-case-modal');
    }

    public function updateCase()
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned('error', 'pages/community/board.account_banned_flash')) {
            return;
        }

        if (! $this->hitRateLimit('community-write', 15, 60)) {
            return;
        }

        $this->edit_title = $this->cleanText($this->edit_title);
        $this->edit_body = $this->cleanBody($this->edit_body);
        $this->edit_locations = $this->sanitizeLocationsInput($this->edit_locations);

        $caseCategoryRule = Rule::exists('categories', 'id')
            ->where(fn($q) => $q->where('section', 'community_case')->where('is_active', true));

        $this->validate([
            'edit_title'                   => 'required|string|max:255',
            'edit_category_id'             => ['required', $caseCategoryRule],
            'edit_body'                    => 'required|string|min:50|max:50000',
            'edit_case_status'             => ['required', new Enum(CommunityCaseStatus::class)],

            'edit_locations'               => 'nullable|array|max:10',
            'edit_locations.*.id'          => 'nullable|integer',
            'edit_locations.*.title'       => 'nullable|string|max:255',
            'edit_locations.*.description' => 'nullable|string|max:2000',
            'edit_locations.*.latitude'    => 'nullable|numeric|between:-90,90|required_with:edit_locations.*.longitude',
            'edit_locations.*.longitude'   => 'nullable|numeric|between:-180,180|required_with:edit_locations.*.latitude',
        ]);

        $case = CommunityCase::findOrFail($this->editingCaseId);

        if ($case->user_id !== Auth::id() && ! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            abort(403, __('pages/community/board.unauthorized_action'));
        }

        $newStatus = $case->moderation_status;
        if (! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            $newStatus = 'pending';
        }

        DB::transaction(function () use ($case, $newStatus) {
            $case->update([
                'title'             => $this->edit_title,
                'category_id'       => $this->edit_category_id,
                'body'              => $this->edit_body,
                'moderation_status' => $newStatus,
                'case_status'       => $this->edit_case_status,
            ]);

            $this->syncCaseLocations($case, $this->edit_locations);
        });

        $this->reset(['editingCaseId', 'edit_title', 'edit_category_id', 'edit_body', 'edit_case_status', 'edit_locations']);
        $this->edit_case_status = CommunityCaseStatus::OPEN->value;
        $this->edit_locations = [];

        session()->flash('message', __('pages/community/board.case_updated_success'));
        $this->dispatch('close-edit-case-modal');
    }

    public function deleteCase(int $caseId)
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned('error', 'pages/community/board.account_banned_flash')) {
            return;
        }

        if (! $this->hitRateLimit('community-delete', 20, 60)) {
            return;
        }

        $case = CommunityCase::with('locations.translations')->findOrFail($caseId);

        if ($case->user_id !== Auth::id() && ! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            abort(403, __('pages/community/board.unauthorized_delete'));
        }

        DB::transaction(function () use ($case) {
            foreach ($case->locations as $location) {
                $location->translations()->delete();
                $location->delete();
            }
            $case->votes()->delete();
            $case->delete();
        });

        session()->flash('message', __('pages/community/board.case_deleted_success'));
    }

    protected function sanitizeLocationsInput(array $items): array
    {
        return array_values(array_map(function ($item) {
            return [
                'id'          => $item['id'] ?? null,
                'title'       => $this->cleanText($item['title'] ?? ''),
                'latitude'    => $item['latitude'] ?? '',
                'longitude'   => $item['longitude'] ?? '',
                'description' => $this->cleanBody($item['description'] ?? ''),
            ];
        }, $items));
    }

    protected function syncCaseLocations(CommunityCase $case, array $items): void
    {
        $locale = $case->locale ?: app()->getLocale();
        $keptIds = [];

        foreach ($items as $item) {
            $lat = $item['latitude'] ?? null;
            $lng = $item['longitude'] ?? null;
            $title = $this->cleanText($item['title'] ?? '');
            $desc = $this->cleanBody($item['description'] ?? '');

            if (! filled($lat) || ! filled($lng)) {
                continue;
            }

            $locationId = $item['id'] ?? null;
            $location = $locationId
                ? $case->locations()->where('id', $locationId)->first()
                : null;

            if ($location) {
                $location->update([
                    'latitude'  => (float) $lat,
                    'longitude' => (float) $lng,
                ]);
            } else {
                $location = $case->locations()->create([
                    'latitude'  => (float) $lat,
                    'longitude' => (float) $lng,
                ]);
            }

            $keptIds[] = $location->id;

            $location->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title'       => $title !== '' ? $title : __('pages/community/board.default_location_title'),
                    'description' => $desc !== '' ? $desc : null,
                ]
            );
        }

        $locationsToDelete = empty($keptIds)
            ? $case->locations()->with('translations')->get()
            : $case->locations()->whereNotIn('id', $keptIds)->with('translations')->get();

        foreach ($locationsToDelete as $oldLoc) {
            $oldLoc->translations()->delete();
            $oldLoc->delete();
        }
    }

    public function vote(int $caseId, int $requestedVote)
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned('error', 'pages/community/board.account_banned_flash')) {
            return;
        }

        if (! $this->hitRateLimit('community-vote', 40, 60)) {
            return;
        }

        if (! in_array($requestedVote, [1, -1], true)) {
            return;
        }

        $case = CommunityCase::findOrFail($caseId);
        $userId = Auth::id();

        $existingVote = $case->votes()->where('user_id', $userId)->first();

        if ($existingVote) {
            if ((int) $existingVote->vote === $requestedVote) {
                $existingVote->delete();
            } else {
                $existingVote->update(['vote' => $requestedVote]);
            }
        } else {
            $case->votes()->create([
                'user_id' => $userId,
                'vote'    => $requestedVote,
            ]);
        }
    }

    public function render()
    {
        $query = CommunityCase::query()
            ->where('moderation_status', 'approved')
            ->with(['author', 'category.translations', 'votes'])
            ->latest();

        if ($this->selectedLocale !== 'all') {
            $query->where('locale', $this->selectedLocale);
        }

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        $cases = $query->paginate(9);

        $categories = Category::where('section', 'community_case')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['translations' => fn($q) => $q->where('locale', app()->getLocale())])
            ->get();

        return view('livewire.community-board', [
            'cases'      => $cases,
            'categories' => $categories,
            'locales'    => LaravelLocalization::getSupportedLocales(),
        ]);
    }
}
