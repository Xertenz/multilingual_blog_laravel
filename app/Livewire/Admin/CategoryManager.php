<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CategoryManager extends Component
{
    use WithPagination;
    use WithFileUploads;

    public string $pageTitle = '';

    // ✅ الفلترة
    public string $sectionFilter = '';
    public string $search = '';

    // ✅ حالة النموذج (Modal)
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $section = '';
    public string $label = '';
    public int $sort_order = 0;
    public bool $is_active = true;
    public array $translations = [];

    // ✅ رفع الصور
    public $featured_img = null;
    public ?string $currentImageUrl = null;
    public bool $removeCurrentImage = false;

    public function getSectionsProperty(): array
    {
        return [
            'article'        => __('pages/admin/categories.section_article'),
            'book'           => __('pages/admin/categories.section_book'),
            'community_case' => __('pages/admin/categories.section_community_case'),
            'game'           => __('pages/admin/categories.section_game'),
            'media_summary'  => __('pages/admin/categories.section_media_summary'),

            'story'          => __('pages/admin/categories.section_story'),
        ];
    }

    public function mount(string $pageTitle = '', string $defaultSection = '')
    {
        $this->pageTitle = $pageTitle !== '' ? $pageTitle : __('pages/admin/categories.default_page_title');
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
        $this->sort_order = 0;
        $this->is_active = true;
        $this->translations = $this->emptyTranslations();
        $this->featured_img = null;
        $this->currentImageUrl = null;
        $this->removeCurrentImage = false;
        $this->showModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetValidation();

        $model = Category::with('translations', 'media')->findOrFail($id);

        $this->editingId = $id;
        $this->section = $model->section;
        $this->label = $model->label;
        $this->sort_order = (int) ($model->sort_order ?? 0);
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

        $this->currentImageUrl = $model->getFirstMediaUrl('featured_imgs', 'thumb') ?: null;
        $this->featured_img = null;
        $this->removeCurrentImage = false;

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
                Rule::unique('categories', 'label')
                    ->where(fn($q) => $q->where('section', $this->section))
                    ->ignore($this->editingId),
            ],
            'sort_order'                      => 'nullable|integer|min:0',
            'is_active'                       => 'boolean',
            'featured_img'                    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'translations.*.name'             => 'nullable|string|max:100',
            'translations.*.slug'             => 'nullable|string|max:100',
            'translations.*.description'      => 'nullable|string',
            'translations.*.meta_title'       => 'nullable|string|max:150',
            'translations.*.meta_description' => 'nullable|string|max:255',
        ];

        if (!$this->editingId && !$this->featured_img) {
            $rules['featured_img'] = 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120';
        }

        $this->validate($rules);

        $data = [
            'section'    => $this->section,
            'label'      => $sluggedLabel,
            'sort_order' => (int) ($this->sort_order ?? 0),
            'is_active'  => $this->is_active,
        ];

        if ($this->editingId) {
            $model = Category::findOrFail($this->editingId);
            $model->update($data);
        } else {
            $data['user_id'] = auth()->id();
            $model = Category::create($data);
        }

        // معالجة الصورة
        if ($this->featured_img) {
            if ($model->hasMedia('featured_imgs')) {
                $model->clearMediaCollection('featured_imgs');
            }

            $fileName = uniqid() . '.' . strtolower($this->featured_img->getClientOriginalExtension());
            $model->addMedia($this->featured_img->getRealPath())
                ->usingFileName($fileName)
                ->withResponsiveImages()
                ->toMediaCollection('featured_imgs');
        } elseif ($this->removeCurrentImage && $model->hasMedia('featured_imgs')) {
            $model->clearMediaCollection('featured_imgs');
        }

        // مزامنة الترجمات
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

        $this->showModal = false;
        $isUpdate = (bool) $this->editingId;

        $this->dispatch('toast', [
            'icon'  => 'success',
            'title' => $isUpdate ? __('pages/admin/categories.toast_updated_title') : __('pages/admin/categories.toast_saved_title'),
            'text'  => $isUpdate ? __('pages/admin/categories.toast_updated_text') : __('pages/admin/categories.toast_saved_text'),
        ]);

        $this->reset(['section', 'label', 'sort_order', 'is_active', 'translations', 'editingId', 'featured_img', 'currentImageUrl', 'removeCurrentImage']);
        $this->translations = $this->emptyTranslations();
    }

    public function delete(int $id)
    {
        $model = Category::findOrFail($id);
        $model->clearMediaCollection('featured_imgs');
        $model->translations()->delete();
        $model->delete();

        $this->dispatch('toast', [
            'icon'  => 'success',
            'title' => __('pages/admin/categories.toast_deleted_title'),
            'text'  => __('pages/admin/categories.toast_deleted_text'),
        ]);
    }

    public function toggleActive(int $id)
    {
        $model = Category::findOrFail($id);
        $model->update(['is_active' => !$model->is_active]);

        $this->dispatch('toast', [
            'icon'  => 'info',
            'title' => __('pages/admin/categories.toast_status_title'),
            'text'  => $model->is_active ? __('pages/admin/categories.toast_activated') : __('pages/admin/categories.toast_deactivated'),
        ]);
    }

    public function render()
    {
        $query = Category::with('translations', 'media')
            ->orderBy('section')
            ->orderBy('sort_order')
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

        return view('livewire.admin.category-manager', compact('items', 'supportedLocales'));
    }
}
