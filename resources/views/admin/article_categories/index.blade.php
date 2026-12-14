@extends('layouts.admin.master')
@section('title', __('pages/admin/categories.page_title_article'))

@section('content')
    <livewire:admin.category-manager
        :model-type="\App\Models\ArticleCategory::class"
        :translation-type="\App\Models\ArticleCategoryTranslation::class"
        foreign-key="article_category_id"
        count-relation="articles"
        :page-title="__('pages/admin/categories.page_title_article')" />
@endsection