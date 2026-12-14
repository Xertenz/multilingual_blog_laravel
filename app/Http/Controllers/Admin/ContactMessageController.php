<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactMessage::with('user')->latest();

        if ($request->filled('status') && in_array($request->status, ['unread', 'read', 'replied'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('subject')) {
            $query->where('subject', $request->subject);
        }

        $messages = $query->paginate(15)->withQueryString();

        $counts = [
            'all'     => ContactMessage::count(),
            'unread'  => ContactMessage::where('status', 'unread')->count(),
            'read'    => ContactMessage::where('status', 'read')->count(),
            'replied' => ContactMessage::where('status', 'replied')->count(),
        ];

        return view('admin.contact_messages.index', compact('messages', 'counts'));
    }

    public function show(ContactMessage $contactMessage): View
    {
        if ($contactMessage->status === 'unread') {
            $contactMessage->update(['status' => 'read']);
        }

        $contactMessage->load('user');

        return view('admin.contact_messages.show', compact('contactMessage'));
    }

    public function updateStatus(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:unread,read,replied'],
        ]);

        $contactMessage->update(['status' => $validated['status']]);

        return back()->with('success', __('pages/admin/contact_messages.status_updated'));
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', __('pages/admin/contact_messages.deleted_success'));
    }
}
