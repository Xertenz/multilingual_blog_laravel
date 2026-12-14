@extends('layouts.admin.master')

@section('title', __('pages/admin/tags.page_title_book'))

@section('content')
    <livewire:admin.tag-manager
        :model-type="\App\Models\BookTag::class"
        :translation-type="\App\Models\BookTagTranslation::class"
        default-section="book"
        :page-title="__('pages/admin/tags.page_title_book')" />
@endsection