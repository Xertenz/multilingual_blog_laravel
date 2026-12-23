<?php

namespace App\Livewire;

use App\Enums\CommunityCaseStatus;
use App\Livewire\Concerns\GuardsMemberActions;
use App\Models\Category;
use App\Models\CommunityCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Livewire\Component;

class CommunityCaseShow extends Component
{
    use GuardsMemberActions;

    public CommunityCase $communityCase;

    // خصائص Modal التعديل
    public bool $showEditModal = false;
    public string $edit_title = '';
    public string $edit_category_id = '';
    public string $edit_body = '';
    public string $edit_case_status = CommunityCaseStatus::OPEN->value;

    // مواقع القضية عند التعديل (متعدد)
    public array $edit_locations = [];

    public function mount(int $id, ?string $slug = null)
    {
        $this->communityCase = CommunityCase::where('id', $id)
            ->where('moderation_status', 'approved')
            ->with(['author', 'category.translations', 'locations.translations'])
            ->firstOrFail();

        $this->communityCase->increment('views_count');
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

    protected function validationAttributes(): array
    {
        return [
            'edit_title'                   => __('pages/community/case.field_title'),
            'edit_category_id'             => __('pages/community/case.field_category'),
            'edit_body'                    => __('pages/community/case.field_body'),
            'edit_case_status'             => __('pages/community/case.field_status'),
            'edit_locations.*.title'       => __('pages/community/case.field_location_title'),
            'edit_locations.*.description' => __('pages/community/case.field_location_notes'),
            'edit_locations.*.latitude'    => __('pages/community/case.field_latitude'),
            'edit_locations.*.longitude'   => __('pages/community/case.field_longitude'),
        ];
    }

    public function openEditModal()
    {
        if ($redirect = $this->ensureAuthenticatedMember()) {
            return $redirect;
        }

        if (! $this->ensureNotBanned('error', 'pages/community/board.account_banned_flash')) {
            return;
        }

        if ($this->communityCase->user_id !== Auth::id() && ! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            abort(403, __('pages/community/case.unauthorized_edit'));
        }

        if ($this->communityCase->moderation_status === 'rejected') {
            session()->flash('error', __('pages/community/case.cannot_edit_rejected'));
            return;
        }

        $this->communityCase->loadMissing('locations.translations');

        $this->edit_locations = $this->communityCase->locations->map(function ($loc) {
            $t = $loc->translation;
            return [
                'id'          => $loc->id,
                'title'       => $t?->title ?? '',
                'latitude'    => $loc->latitude,
                'longitude'   => $loc->longitude,
                'description' => $t?->description ?? '',
            ];
        })->values()->all();

        $this->edit_title       = $this->communityCase->title;
        $this->edit_category_id = (string) $this->communityCase->category_id;
        $this->edit_body        = $this->communityCase->body;
        $this->edit_case_status = $this->communityCase->case_status?->value ?? $this->communityCase->case_status ?? CommunityCaseStatus::OPEN->value;

        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->resetValidation();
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

        if ($this->communityCase->user_id !== Auth::id() && ! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            abort(403, __('pages/community/case.unauthorized_action'));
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

        $newStatus = $this->communityCase->moderation_status;
        if (! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            $newStatus = 'pending';
        }

        DB::transaction(function () use ($newStatus) {
            $this->communityCase->update([
                'title'             => $this->edit_title,
                'category_id'       => $this->edit_category_id,
                'body'              => $this->edit_body,
                'moderation_status' => $newStatus,
                'case_status'       => $this->edit_case_status,
            ]);

            $this->syncCaseLocations($this->communityCase, $this->edit_locations);
        });

        $this->communityCase->load('locations.translations');
        $this->dispatch('case-locations-updated', locations: $this->formatCaseLocations());

        $this->reset(['edit_locations']);
        $this->edit_locations = [];

        $this->showEditModal = false;
        session()->flash('message', __('pages/community/case.case_updated_success'));
    }

    public function deleteCase()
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

        if ($this->communityCase->user_id !== Auth::id() && ! Auth::user()->hasAnyRole(['super-admin', 'editor'])) {
            abort(403, __('pages/community/case.unauthorized_delete'));
        }

        $this->communityCase->loadMissing('locations.translations');

        DB::transaction(function () {
            foreach ($this->communityCase->locations as $location) {
                $location->translations()->delete();
                $location->delete();
            }

            $this->communityCase->votes()->delete();
            $this->communityCase->delete();
        });

        session()->flash('message', __('pages/community/case.case_deleted_success'));

        return redirect()->route('community.cases.index');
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
                    'title'       => $title !== '' ? $title : __('pages/community/case.default_case_location'),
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

    protected function formatCaseLocations(): array
    {
        return $this->communityCase->locations->map(function ($loc) {
            $t = $loc->translation;
            return [
                'latitude'    => (float) $loc->latitude,
                'longitude'   => (float) $loc->longitude,
                'title'       => $t?->title ?? __('pages/community/case.default_location'),
                'description' => $t?->description ?? '',
            ];
        })->values()->all();
    }

    public function vote(int $requestedVote)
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

        $userId = Auth::id();
        $existingVote = $this->communityCase->votes()
            ->where('user_id', $userId)
            ->first();

        if ($existingVote) {
            if ((int) $existingVote->vote === $requestedVote) {
                $existingVote->delete();
            } else {
                $existingVote->update(['vote' => $requestedVote]);
            }
        } else {
            $this->communityCase->votes()->create([
                'user_id' => $userId,
                'vote'    => $requestedVote,
            ]);
        }

        $this->communityCase->load('votes');
    }

    public function render()
    {
        $categoryTrans = $this->communityCase->category?->translations()
            ->where('locale', app()->getLocale())
            ->first() ?? $this->communityCase->category?->translations()->first();

        $categories = Category::where('section', 'community_case')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['translations' => fn($q) => $q->where('locale', app()->getLocale())])
            ->get();

        return view('livewire.community-case-show', [
            'categoryTrans' => $categoryTrans,
            'categories' => $categories,
        ]);
    }
}
