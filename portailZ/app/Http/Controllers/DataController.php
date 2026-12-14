<?php

namespace App\Http\Controllers;

use App\DataTables\DataDataTable;
use App\Models\Data;
use App\Models\Partenaire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DataController extends Controller
{
    public function index(DataDataTable $dataTable)
    {
        return $dataTable->render('data.index');
    }


    public function create(): View
    {
        $partenaires = Partenaire::orderBy('nom')->get(['id', 'nom']);

        return view('data.create', compact('partenaires'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reference'      => ['nullable', 'string', 'max:100', 'unique:data,reference'],
            'titre'          => ['required', 'string', 'min:3', 'max:255'],
            'description'    => ['nullable', 'string', 'max:2000'],
            'periode'        => ['nullable', 'string', 'max:50'],
            'partenaire_id'  => ['required', 'integer', 'exists:partenaires,id'],
            'fichier'        => ['required', 'file', 'mimes:csv,txt,xlsx,xls,json', 'max:20480'], // Max 20 Mo
        ]);

        $file = $request->file('fichier');
        $path = $file->store('data_uploads', 'public');

        // Comptage automatique des lignes si c'est un fichier CSV
        $lineCount = null;
        if (in_array(strtolower($file->getClientOriginalExtension()), ['csv', 'txt'])) {
            $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $lineCount = max(0, count($lines) - 1); // Exclut l'en-tête
        }

        Data::create([
            'reference'      => $validated['reference'] ?: 'DEP-' . date('Y') . '-' . strtoupper(Str::random(5)),
            'titre'          => $validated['titre'],
            'description'    => $validated['description'] ?? null,
            'periode'        => $validated['periode'] ?? null,
            'partenaire_id'  => $validated['partenaire_id'],
            'environment_id' => $validated['environment_id'],
            'fichier_path'   => $path,
            'fichier_nom'    => $file->getClientOriginalName(),
            'fichier_taille' => $file->getSize(),
            'extension'      => strtolower($file->getClientOriginalExtension()),
            'nombre_lignes'  => $lineCount,
            'statut'         => 'STATUT_EN_ATTENTE',
            'user_id'        => Auth::id(),
        ]);

        return redirect()
            ->route('data.index')
            ->with('success', __('Dépôt de données enregistré avec succès.'));
    }
}
