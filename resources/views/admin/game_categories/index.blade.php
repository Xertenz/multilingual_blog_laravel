@extends('layouts.admin.master')
@section('title', __('pages/admin/categories.page_title_game'))

@section('content')
    <livewire:admin.category-manager
        :model-type="\App\Models\GameCategory::class"
        :translation-type="\App\Models\GameCategoryTranslation::class"
        foreign-key="game_category_id"
        count-relation="games"
        :page-title="__('pages/admin/categories.page_title_game')" />
@endsection