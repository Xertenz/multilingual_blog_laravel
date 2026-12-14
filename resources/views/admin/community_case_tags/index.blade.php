@extends('layouts.admin.master')

@section('title', __('pages/admin/tags.page_title_community_case'))

@section('content')
    <livewire:admin.tag-manager
        :model-type="\App\Models\CommunityCaseTag::class"
        :translation-type="\App\Models\CommunityCaseTagTranslation::class"
        default-section="community_case"
        :page-title="__('pages/admin/tags.page_title_community_case')" />
@endsection