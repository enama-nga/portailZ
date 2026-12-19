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
        abort_unless(Auth::user()?->hasRole(['admin']), 403);

        $query = AuditLog::with('user')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->string('action'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $perPage = in_array((int) $request->input('per_page'), [15, 25, 50, 100])
            ? (int) $request->input('per_page')
            : 15;

        $logs = $query->paginate($perPage)->withQueryString();

        return view('audit.index', compact('logs', 'perPage'));
    }
}
