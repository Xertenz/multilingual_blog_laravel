{{-- resources/views/admin/media_summary_tags/index.blade.php --}}
@extends('layouts.admin.master')

@section('title', __('pages/admin/tags.page_title_media_summary'))

@section('content')
    <livewire:admin.tag-manager
        :model-type="\App\Models\MediaSummaryTag::class"
        :translation-type="\App\Models\MediaSummaryTagTranslation::class"
        default-section="media_summary"
        :page-title="__('pages/admin/tags.page_title_media_summary')" />
@endsection