@extends('layouts.admin.master')
@section('title', __('pages/admin/categories.page_title_community_case'))

@section('content')
    <livewire:admin.category-manager
        :model-type="\App\Models\CommunityCaseCategory::class"
        :translation-type="\App\Models\CommunityCaseCategoryTranslation::class"
        foreign-key="community_case_category_id"
        count-relation="communityCases"
        :page-title="__('pages/admin/categories.page_title_community_case')" />
@endsection