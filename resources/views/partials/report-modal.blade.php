<!-- نافذة إرسال البلاغ العامة -->
<div id="report-modal"
     class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="report-modal-title"
     onclick="if (event.target === this) window.closeReportModal()">
    <div class="bg-slate-900 border border-slate-800 w-full max-w-md rounded-2xl p-6 shadow-2xl relative">
        <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-800">
            <h3 id="report-modal-title" class="text-lg font-bold text-white">{{ __('reports.modal.title') }}</h3>
            <button type="button" onclick="window.closeReportModal()" class="text-gray-400 hover:text-white" aria-label="{{ __('reports.modal.close') }}">✕</button>
        </div>

        <form id="report-modal-form" action="{{ route('reports.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="reportable_type" id="report-modal-type" value="{{ old('reportable_type') }}">
            <input type="hidden" name="reportable_id" id="report-modal-id" value="{{ old('reportable_id') }}">

            <div>
                <label for="report-modal-reason" class="block text-xs font-semibold text-gray-400 mb-1">{{ __('reports.modal.reason_label') }}</label>
                <select id="report-modal-reason" name="reason_type" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-red-600" required>
                    <option value="">{{ __('reports.modal.reason_placeholder') }}</option>
                    @foreach(\App\Enums\ReportReason::cases() as $reason)
                        <option value="{{ $reason->value }}" @selected(old('reason_type') === $reason->value)>{{ $reason->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="report-modal-details" class="block text-xs font-semibold text-gray-400 mb-1">{{ __('reports.modal.details_label') }}</label>
                <textarea id="report-modal-details" name="details" rows="3" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-red-600" placeholder="{{ __('reports.modal.details_placeholder') }}">{{ old('details') }}</textarea>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-800">
                <button type="button" onclick="window.closeReportModal()" class="px-4 py-2 bg-slate-800 text-gray-300 rounded-lg text-xs font-semibold hover:bg-slate-700">{{ __('reports.modal.cancel') }}</button>
                <button type="submit" class="px-5 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 shadow-lg shadow-red-600/20">{{ __('reports.modal.submit') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.openReportModal = function (type, id) {
        const typeInput = document.getElementById('report-modal-type');
        const idInput = document.getElementById('report-modal-id');
        const modal = document.getElementById('report-modal');

        if (typeInput) typeInput.value = type;
        if (idInput) idInput.value = id;
        if (modal) modal.classList.remove('hidden');
    };

    window.closeReportModal = function () {
        const modal = document.getElementById('report-modal');
        const form = document.getElementById('report-modal-form');

        if (modal) modal.classList.add('hidden');
        if (form) form.reset();
    };

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('report-modal');
            if (modal && !modal.classList.contains('hidden')) {
                window.closeReportModal();
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const hasReportOldInput = @json(
            old('reportable_type') !== null
            || old('reportable_id') !== null
            || old('reason_type') !== null
            || old('details') !== null
        );

        if (hasReportOldInput) {
            const modal = document.getElementById('report-modal');
            if (modal) modal.classList.remove('hidden');
        }
    });
</script>