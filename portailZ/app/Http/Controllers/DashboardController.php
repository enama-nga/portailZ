<?php

namespace App\Http\Controllers;

use App\Enums\DataStatus;
use App\Models\Data;
use App\Models\Partenaire;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Filtrage des données selon le rôle de l'utilisateur
        $baseQuery = Data::query();

        if ($user->hasRole('manager')) {
            $baseQuery->where('partenaire_id', $user->partenaire);
        } elseif (! $user->hasRole('admin')) {
            $baseQuery->where('user_id', $user->id);
        }

        // Statistiques globales des dépôts
        $stats = [
            'total'     => (clone $baseQuery)->count(),
            'pending'   => (clone $baseQuery)->where('statut', DataStatus::EN_ATTENTE->value)->count(),
            'validated' => (clone $baseQuery)->where('statut', DataStatus::VALIDE->value)->count(),
            'published' => (clone $baseQuery)->where('statut', DataStatus::PUBLIE->value)->count(),
            'rejected'  => (clone $baseQuery)->where('statut', DataStatus::REJETE->value)->count(),
            'partners'  => Partenaire::count(),
            'users'     => User::where('active', 1)->count(),
        ];

        // Top 5 des structures partenaires (visible par admin / manager)
        $topPartners = Data::select('partenaire_id', DB::raw('count(*) as total'))
            ->with('partenaireName')
            ->whereNotNull('partenaire_id')
            ->groupBy('partenaire_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // 6 derniers dépôts accessibles à l'utilisateur
        $recentDeposits = (clone $baseQuery)
            ->with(['partenaireName', 'userName'])
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard.index', compact('stats', 'topPartners', 'recentDeposits'));
    }
}
