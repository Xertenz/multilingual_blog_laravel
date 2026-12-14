<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot anti-spam: إذا قام بوت بتعبئة هذا الحقل المخفي نتجاهل الطلب بهدوء
        if ($request->filled('website')) {
            return back()->with('success', __('pages/static/contact.success_message'));
        }

        $validated = $request->validate([
            'name'      => ['required', 'string', 'min:2', 'max:120'],
            'email'     => ['required', 'email:rfc', 'max:190'],
            'subject'   => ['required', 'string', 'in:general,correction,suggestion,collaboration,other'],
            'message'   => ['required', 'string', 'min:10', 'max:5000'],
            'anonymous' => ['nullable', 'boolean'],
        ]);

        $isAnonymous = (bool) ($validated['anonymous'] ?? false);

        ContactMessage::create([
            'user_id'      => $isAnonymous ? null : auth()->id(),
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'subject'      => $validated['subject'],
            'message'      => $validated['message'],
            'is_anonymous' => $isAnonymous,
            'status'       => 'unread',
            'ip_address'   => $request->ip(),
        ]);

        return back()->with('success', __('pages/static/contact.success_message'));
    }
}
