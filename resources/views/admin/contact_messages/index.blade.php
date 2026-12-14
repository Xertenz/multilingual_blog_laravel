@extends('layouts.admin.master')

@section('title', __('pages/admin/contact_messages.title'))

@section('content')
<div class="container mx-auto pb-8 px-4">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800">{{ __('pages/admin/contact_messages.heading') }}</h1>
            <p class="text-sm text-slate-500">{{ __('pages/admin/contact_messages.subtitle') }}</p>
        </div>

        {{-- Status Filter Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            @php $currentStatus = request('status'); @endphp
            <a href="{{ route('admin.contact-messages.index') }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ !$currentStatus ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                {{ __('pages/admin/contact_messages.filter_all') }} ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.contact-messages.index', ['status' => 'unread']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $currentStatus === 'unread' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                {{ __('pages/admin/contact_messages.filter_unread') }} ({{ $counts['unread'] }})
            </a>
            <a href="{{ route('admin.contact-messages.index', ['status' => 'read']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $currentStatus === 'read' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                {{ __('pages/admin/contact_messages.filter_read') }} ({{ $counts['read'] }})
            </a>
            <a href="{{ route('admin.contact-messages.index', ['status' => 'replied']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $currentStatus === 'replied' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                {{ __('pages/admin/contact_messages.filter_replied') }} ({{ $counts['replied'] }})
            </a>
        </div>
    </div>

    {{-- Messages Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/contact_messages.col_id') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/contact_messages.col_sender') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/contact_messages.col_subject') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/contact_messages.col_message') }}</th>
                        <th class="py-3 px-4 text-center">{{ __('pages/admin/contact_messages.col_status') }}</th>
                        <th class="py-3 px-4 text-start">{{ __('pages/admin/contact_messages.col_date') }}</th>
                        <th class="py-3 px-4 text-end">{{ __('pages/admin/contact_messages.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($messages as $msg)
                        <tr class="hover:bg-slate-50/70 transition-colors {{ $msg->status === 'unread' ? 'bg-amber-50/30' : '' }}">
                            <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">
                                #{{ $msg->id }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-800">{{ $msg->name }}</div>
                                <div dir="ltr" class="text-xs text-slate-500 text-start">{{ $msg->email }}</div>
                                @if($msg->user)
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ __('pages/admin/contact_messages.registered_user') }}: {{ $msg->user->name }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ __('pages/admin/contact_messages.subjects.' . $msg->subject) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-xs">
                                <p class="truncate">{{ \Illuminate\Support\Str::limit($msg->message, 70) }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($msg->status === 'unread')
                                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ __('pages/admin/contact_messages.status_unread') }}
                                    </span>
                                @elseif($msg->status === 'read')
                                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ __('pages/admin/contact_messages.status_read') }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ __('pages/admin/contact_messages.status_replied') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $msg->created_at->format('Y-m-d H:i') }}
                            </td>
                            <td class="py-3.5 px-4 text-end whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.contact-messages.show', $msg->id) }}"
                                       class="bg-indigo-50 text-indigo-600 hover:bg-indigo-100 border border-indigo-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors">
                                        {{ __('pages/admin/contact_messages.view_btn') }}
                                    </a>

                                    <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST" class="inline delete-message-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 px-2.5 py-1 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                            {{ __('pages/admin/contact_messages.delete_btn') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <p class="text-sm font-medium text-slate-600">{{ __('pages/admin/contact_messages.empty_title') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $messages->links() }}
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

        document.querySelectorAll('.delete-message-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: @json(__('pages/admin/contact_messages.confirm_delete_title')),
                    text: @json(__('pages/admin/contact_messages.confirm_delete_text')),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: @json(__('pages/admin/contact_messages.confirm_delete_btn')),
                    cancelButtonText: @json(__('pages/admin/contact_messages.cancel_btn'))
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush