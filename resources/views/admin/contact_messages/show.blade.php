@php
    $pageIsRtl = in_array(app()->getLocale(), ['ar', 'fa', 'ur'], true);
@endphp

@extends('layouts.admin.master')

@section('title', __('pages/admin/contact_messages.message_details'))

@section('content')
<div class="container mx-auto pb-8 px-4 max-w-4xl">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800">
                {{ __('pages/admin/contact_messages.message_details') }} #{{ $contactMessage->id }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ __('pages/admin/contact_messages.subjects.' . $contactMessage->subject) }}
            </p>
        </div>

        <a href="{{ route('admin.contact-messages.index') }}"
           class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-2 rounded-lg">
            {!! $pageIsRtl ? '&rarr;' : '&larr;' !!} {{ __('pages/admin/contact_messages.back_btn') }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Sender Info --}}
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-5 space-y-4">
            <h2 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3">
                {{ __('pages/admin/contact_messages.sender_info') }}
            </h2>

            <div>
                <div class="text-xs text-slate-400">{{ __('pages/admin/contact_messages.sender_name') }}</div>
                <div class="text-sm font-semibold text-slate-800 mt-0.5">{{ $contactMessage->name }}</div>
            </div>

            <div>
                <div class="text-xs text-slate-400">{{ __('pages/admin/contact_messages.sender_email') }}</div>
                <div dir="ltr" class="text-sm font-medium text-indigo-600 text-start mt-0.5">{{ $contactMessage->email }}</div>
            </div>

            <div>
                <div class="text-xs text-slate-400">{{ __('pages/admin/contact_messages.linked_account') }}</div>
                <div class="text-sm text-slate-700 mt-0.5">
                    @if($contactMessage->user)
                        {{ $contactMessage->user->name }} (#{{ $contactMessage->user->id }})
                    @else
                        <span class="text-slate-400">{{ __('pages/admin/contact_messages.no_linked_account') }}</span>
                    @endif
                </div>
            </div>

            <div>
                <div class="text-xs text-slate-400">{{ __('pages/admin/contact_messages.sent_at') }}</div>
                <div class="text-sm text-slate-700 mt-0.5">{{ $contactMessage->created_at->format('Y-m-d H:i:s') }}</div>
            </div>

            @if($contactMessage->ip_address)
            <div>
                <div class="text-xs text-slate-400">{{ __('pages/admin/contact_messages.ip_address') }}</div>
                <div dir="ltr" class="text-xs font-mono text-slate-500 text-start mt-0.5">{{ $contactMessage->ip_address }}</div>
            </div>
            @endif
        </div>

        {{-- Message Body & Actions --}}
        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between gap-6">
            <div>
                <h2 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">
                    {{ __('pages/admin/contact_messages.full_message') }}
                </h2>

                <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 border border-slate-200/80 rounded-xl p-4">
                    {{ $contactMessage->message }}
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                {{-- Update Status --}}
                <form action="{{ route('admin.contact-messages.status', $contactMessage->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 px-3 py-2 focus:border-indigo-500 focus:outline-none">
                        <option value="unread" {{ $contactMessage->status === 'unread' ? 'selected' : '' }}>{{ __('pages/admin/contact_messages.status_unread') }}</option>
                        <option value="read" {{ $contactMessage->status === 'read' ? 'selected' : '' }}>{{ __('pages/admin/contact_messages.status_read') }}</option>
                        <option value="replied" {{ $contactMessage->status === 'replied' ? 'selected' : '' }}>{{ __('pages/admin/contact_messages.status_replied') }}</option>
                    </select>
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition-colors cursor-pointer">
                        {{ __('pages/admin/contact_messages.update_status_btn') }}
                    </button>
                </form>

                {{-- Direct Mailto Reply --}}
                <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: ' . __('pages/admin/contact_messages.subjects.' . $contactMessage->subject)) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold transition-colors">
                    <span>{{ __('pages/admin/contact_messages.reply_via_email') }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            if (typeof showToast === 'function') {
                showToast('success', @json(session('success')));
            }
        @endif
    });
</script>
@endpush