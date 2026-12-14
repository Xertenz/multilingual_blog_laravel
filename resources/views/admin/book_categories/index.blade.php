@extends('layouts.admin.master')
@section('title', __('pages/admin/categories.page_title_book'))

@section('content')
    <livewire:admin.category-manager
        :model-type="\App\Models\BookCategory::class"
        :translation-type="\App\Models\BookCategoryTranslation::class"
        foreign-key="book_category_id"
        count-relation="books"
        :page-title="__('pages/admin/categories.page_title_book')" />
@endsection