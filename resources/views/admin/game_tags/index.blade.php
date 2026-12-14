@extends('layouts.admin.master')

@section('title', __('pages/admin/tags.page_title_game'))

@section('content')
    <livewire:admin.tag-manager
        :model-type="\App\Models\GameTag::class"
        :translation-type="\App\Models\GameTagTranslation::class"
        default-section="game"
        :page-title="__('pages/admin/tags.page_title_game')" />
@endsection