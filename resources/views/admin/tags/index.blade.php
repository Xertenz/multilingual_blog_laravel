@extends('layouts.admin.master')
@section('title', __('pages/admin/tags.page_title_unified'))

@section('content')
    <div class="container mx-auto pb-8 px-4 max-w-7xl">
        <livewire:admin.tag-manager :page-title="__('pages/admin/tags.page_title_unified')" />
    </div>
@endsection