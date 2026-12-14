@extends('layouts.admin.master')
@section('title', __('pages/admin/categories.default_page_title'))

@section('content')
    <div class="container mx-auto pb-8 px-4 max-w-7xl">
        <livewire:admin.category-manager :page-title="__('pages/admin/categories.default_page_title')" />
    </div>
@endsection