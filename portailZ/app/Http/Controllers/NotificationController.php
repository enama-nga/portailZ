<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function read(string $id): RedirectResponse
{
    $notification = Auth::user()
        ->notifications()
        ->where('id', $id)
        ->firstOrFail();

    if ($notification->unread()) {
        $notification->markAsRead();
    }

    return redirect()->to($notification->data['url'] ?? route('data.index'));
}

    public function markAllRead(): RedirectResponse
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back();
    }
}
