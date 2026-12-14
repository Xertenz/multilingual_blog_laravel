<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ContentGallery extends Component
{
    use WithFileUploads;

    public string $modelType;
    public int $modelId;
    public string $collection = 'content_imgs';
    public bool $showModal = false;
    public $newImage;
    public array $images = [];

    public function mount(string $modelType, int $modelId, string $collection = 'content_imgs')
    {
        $this->modelType = $modelType;
        $this->modelId = $modelId;
        $this->collection = $collection;
        $this->loadImages();
    }

    protected function getModel(): ?HasMedia
    {
        if (!class_exists($this->modelType)) {
            return null;
        }

        $model = $this->modelType::find($this->modelId);

        return $model instanceof HasMedia ? $model : null;
    }

    public function loadImages()
    {
        $model = $this->getModel();
        if (!$model) {
            $this->images = [];
            return;
        }

        $this->images = $model->getMedia($this->collection)->map(fn($m) => [
            'id' => $m->id,
            'url' => $m->getUrl(),
            'thumb' => $m->getUrl('thumb') ?? $m->getUrl(),
            'name' => $m->file_name,
        ])->all();
    }

    private function dispatchGalleryUpdated(): void
    {
        $this->dispatch('gallery-images-updated', images: array_map(fn($img) => [
            'id'  => $img['id'],
            'src' => $img['url'],
            'alt' => $img['name'] ?? null,
        ], $this->images));
    }

    public function openModal()
    {
        $this->loadImages();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->newImage = null;
    }

    // ✅ هذا هو المفتاح: يُستدعى تلقائياً بعد رفع newImage
    public function updatedNewImage()
    {
        $this->uploadImage();
    }

    public function uploadImage()
    {
        $this->validate([
            'newImage' => 'required|image|max:5120',
        ]);

        if (!auth()->user()->hasAnyRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }

        $model = $this->getModel();
        if (!$model) {
            $this->addError('newImage', __('pages/admin/content_gallery.model_not_found'));
            return;
        }

        try {
            $model->addMedia($this->newImage->getRealPath())
                ->usingFileName(uniqid() . '.' . strtolower($this->newImage->getClientOriginalExtension()))
                ->withResponsiveImages()
                ->toMediaCollection($this->collection);

            $this->newImage = null;
            $this->loadImages();
            $this->dispatchGalleryUpdated();

            $this->dispatch('image-uploaded');
        } catch (\Throwable $e) {
            \Log::error('Gallery upload failed: ' . $e->getMessage());
            $this->addError('newImage', __('pages/admin/content_gallery.upload_failed', ['error' => $e->getMessage()]));
        }
    }

    public function deleteImage(int $mediaId)
    {
        if (!auth()->user()->hasAnyRole(['super-admin', 'editor', 'writer'])) {
            abort(403);
        }

        $this->resetErrorBag('deleteError');

        $media = Media::find((int) $mediaId);
        if (!$media) {
            $this->addError('deleteError', __('pages/admin/content_gallery.media_not_found'));
            return;
        }

        $model = $this->getModel();
        $expectedMorphType = $model ? $model->getMorphClass() : ltrim($this->modelType, '\\');
        $actualMorphType = ltrim((string) $media->model_type, '\\');

        $matchesModelId = (int) $media->model_id === (int) $this->modelId;
        $matchesModelType = $actualMorphType === $expectedMorphType
            || $actualMorphType === ltrim($this->modelType, '\\');

        if (!$matchesModelId || !$matchesModelType) {
            $this->addError(
                'deleteError',
                __('pages/admin/content_gallery.model_mismatch', [
                    'actual' => $actualMorphType,
                    'media_id' => $media->model_id,
                    'expected' => $expectedMorphType,
                    'model_id' => $this->modelId,
                ])
            );
            return;
        }

        try {
            $media->delete();
            $this->loadImages();
            $this->dispatchGalleryUpdated();
        } catch (\Throwable $e) {
            \Log::error('Gallery delete failed: ' . $e->getMessage());
            $this->addError('deleteError', __('pages/admin/content_gallery.delete_failed', ['error' => $e->getMessage()]));
        }
    }

    public function render()
    {
        return view('livewire.admin.content-gallery');
    }
}
