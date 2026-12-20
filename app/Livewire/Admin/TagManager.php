<?php

namespace App\Livewire\Admin;

use App\Models\Tag;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class TagManager extends Component
{
    use WithPagination;

    public string $pageTitle = '';

    // ✅ الفلترة
    public string $sectionFilter = '';
    public string $search = '';

    // ✅ حالة النموذج (Modal)
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $section = '';
    public string $label = '';
    public bool $is_active = true;
    public array $translations = [];

    public function getSectionsProperty(): array
    {
        return [
            'article'        => __('pages/admin/tags.section_article'),
            'book'           => __('pages/admin/tags.section_book'),
            'community_case' => __('pages/admin/tags.section_community_case'),
            'game'           => __('pages/admin/tags.section_game'),
            'media_summary'  => __('pages/admin/tags.section_media_summary'),

            'story'          => __('pages/admin/tags.section_story'),
        ];
    }

    public function mount(string $pageTitle = '', string $defaultSection = '')
    {
        $this->pageTitle = $pageTitle !== '' ? $pageTitle : __('pages/admin/tags.default_page_title');
        $this->sectionFilter = $defaultSection;
        $this->translations = $this->emptyTranslations();
    }

    public function updatingSectionFilter()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    protected function emptyTranslations(): array
    {
        $out = [];
        foreach (LaravelLocalization::getSupportedLocales() as $code => $props) {
            $out[$code] = [
                'name'             => '',
                'slug'             => '',
                'description'      => '',
                'meta_title'       => '',
                'meta_description' => '',
            ];
        }
        return $out;
    }

    public function openCreateModal()
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->section = $this->sectionFilter ?: '';
        $this->label = '';
        $this->is_active = true;
        $this->translations = $this->emptyTranslations();
        $this->showModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetValidation();

        $model = Tag::with('translations')->findOrFail($id);

        $this->editingId = $id;
        $this->section = $model->section;
        $this->label = $model->label;
        $this->is_active = (bool) $model->is_active;
        $this->translations = $this->emptyTranslations();

        foreach ($model->translations as $trans) {
            $this->translations[$trans->locale] = [
                'name'             => $trans->name,
                'slug'             => $trans->slug,
                'description'      => $trans->description,
                'meta_title'       => $trans->meta_title,
                'meta_description' => $trans->meta_description,
            ];
        }

        $this->showModal = true;
    }

    public function save()
    {
        $sluggedLabel = (string) Str::of($this->label)->slug('-');

        $rules = [
            'section' => ['required', 'string', Rule::in(array_keys($this->sections))],
            'label'   => [
                'required',
                'string',
                'max:50',
                Rule::unique('tags', 'label')
                    ->where(fn($q) => $q->where('section', $this->section))
                    ->ignore($this->editingId),
            ],
            'is_active'                       => 'boolean',
            'translations.*.name'             => 'nullable|string|max:100',
            'translations.*.slug'             => 'nullable|string|max:100',
            'translations.*.description'      => 'nullable|string',
            'translations.*.meta_title'       => 'nullable|string|max:150',
            'translations.*.meta_description' => 'nullable|string|max:255',
        ];

        $this->validate($rules);

        $data = [
            'section'   => $this->section,
            'label'     => $sluggedLabel,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            $model = Tag::findOrFail($this->editingId);
            $model->update($data);
        } else {
            $data['user_id'] = auth()->id();
            $model = Tag::create($data);
        }

        foreach ($this->translations as $locale => $transData) {
            if (empty($transData['name'])) {
                $model->translations()->where('locale', $locale)->delete();
                continue;
            }

            $finalSlug = !empty($transData['slug'])
                ? (string) Str::of($transData['slug'])->slug('-')
                : (string) Str::of($transData['name'])->slug('-');

            $model->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name'             => trim($transData['name']),
                    'slug'             => trim($finalSlug),
                    'description'      => trim($transData['description'] ?? ''),
                    'meta_title'       => trim($transData['meta_title'] ?? $transData['name']),
                    'meta_description' => trim($transData['meta_description'] ?? Str::limit(strip_tags($transData['description'] ?? ''), 150)),
                ]
            );
        }

        $isUpdate = (bool) $this->editingId;

        $this->showModal = false;
        $this->reset(['section', 'label', 'is_active', 'translations', 'editingId']);
        $this->translations = $this->emptyTranslations();

        $this->dispatch('toast', [
            'icon'  => 'success',
            'title' => $isUpdate ? __('pages/admin/tags.toast_updated_title') : __('pages/admin/tags.toast_saved_title'),
            'text'  => $isUpdate ? __('pages/admin/tags.toast_updated_text') : __('pages/admin/tags.toast_saved_text'),
        ]);
    }

    public function delete(int $id)
    {
        $model = Tag::findOrFail($id);
        $model->translations()->delete();
        $model->delete();

        $this->dispatch('toast', [
            'icon'  => 'success',
            'title' => __('pages/admin/tags.toast_deleted_title'),
            'text'  => __('pages/admin/tags.toast_deleted_text'),
        ]);
    }

    public function toggleActive(int $id)
    {
        $model = Tag::findOrFail($id);
        $model->update(['is_active' => !$model->is_active]);

        $this->dispatch('toast', [
            'icon'  => 'info',
            'title' => __('pages/admin/tags.toast_status_title'),
            'text'  => $model->is_active ? __('pages/admin/tags.toast_activated') : __('pages/admin/tags.toast_deactivated'),
        ]);
    }

    public function render()
    {
        $query = Tag::with('translations')
            ->orderBy('section')
            ->latest();

        if ($this->sectionFilter !== '') {
            $query->where('section', $this->sectionFilter);
        }

        if (trim($this->search) !== '') {
            $term = trim($this->search);
            $query->where(function ($q) use ($term) {
                $q->where('label', 'LIKE', "%{$term}%")
                    ->orWhereHas('translations', fn($tq) => $tq->where('name', 'LIKE', "%{$term}%"));
            });
        }

        $items = $query->paginate(10);
        $supportedLocales = LaravelLocalization::getSupportedLocales();

        return view('livewire.admin.tag-manager', compact('items', 'supportedLocales'));
    }
}
