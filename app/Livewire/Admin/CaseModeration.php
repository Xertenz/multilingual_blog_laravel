<?php

namespace App\Livewire\Admin;

use App\Enums\ModerationStatus;
use App\Models\CommunityCase;
use Livewire\Component;
use Livewire\WithPagination;

class CaseModeration extends Component
{
    use WithPagination;

    public string $filter = 'pending'; // التبويب الافتراضي: القضايا المعلقة

    /**
     * قبول القضية ونشرها في لوحة المحققين
     */
    public function approveCase(int $caseId)
    {
        $case = CommunityCase::findOrFail($caseId);
        $case->update([
            'moderation_status' => ModerationStatus::APPROVED,
        ]);

        session()->flash('message', __('pages/admin/case_moderation.case_approved_message'));
    }

    /**
     * رفض القضية
     */
    public function rejectCase(int $caseId)
    {
        $case = CommunityCase::findOrFail($caseId);
        $case->update([
            'moderation_status' => ModerationStatus::REJECTED,
        ]);

        session()->flash('message', __('pages/admin/case_moderation.case_rejected_message'));
    }

    public function render()
    {
        $cases = CommunityCase::query()
            ->where('moderation_status', $this->filter)
            ->with(['author', 'category.translations'])
            ->latest()
            ->paginate(10);

        return view('livewire.admin.case-moderation', [
            'cases' => $cases,
        ])->layout('layouts.admin.master');
    }
}
