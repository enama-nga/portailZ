<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\NewFileTransferNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {    

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'organization' => ['nullable', 'string', 'max:150'],
            'subject' => ['required', 'string', 'in:access,deposit,technical,other'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        // Enregistre le message dans le journal d'audit (si AuditLog est actif)
        if (class_exists(AuditLog::class)) {
            AuditLog::record(
                action: 'contact',
                description: "Contact ({$validated['email']}) : " . __('contact.form.subjects.' . $validated['subject']),
                newValues: $validated
            );
        }

        // Notifie les administrateurs en base de données
        $admins = User::whereHas('roleName', fn ($q) => $q->where('nom', 'admin'))->get();
        if ($admins->isNotEmpty() && class_exists(NewFileTransferNotification::class)) {
            Notification::send($admins, new NewFileTransferNotification(
                senderName: $validated['name'],
                partnerName: $validated['organization'] ?: $validated['email'],
                filesCount: 1,
                transferUrl: route('audit.index')
            ));
        }

        return back()->with('success', __('contact.messages.sent_success'));
    }
}
