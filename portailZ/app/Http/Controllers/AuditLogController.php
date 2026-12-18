<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        // Restreindre l'accès aux administrateurs
        abort_unless(Auth::user()?->hasRole(['admin']), 403);

        $query = AuditLog::with('user')->latest();

        // Filtre par type d'action (created, updated, deleted, downloaded, etc.)
        if ($request->filled('action')) {
            $query->where('action', $request->string('action'));
        }

        // Recherche par description ou nom d'utilisateur
        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $logs = $query->paginate(25)->withQueryString();

        return view('audit.index', compact('logs'));
    }
}
