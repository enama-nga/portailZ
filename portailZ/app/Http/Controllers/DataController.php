<?php

namespace App\Http\Controllers;

use App\DataTables\DataDataTable;
use App\Models\Data;
use App\Enums\DataStatus;
use App\Models\AuditLog;
use App\Models\Partenaire;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Notifications\NewFileTransferNotification;
use Illuminate\Support\Facades\Notification;
use App\Services\FileContentExtractor;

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
            'reference'      => ['nullable', 'string', 'max:100'],
            'titre'          => ['required', 'string', 'min:3', 'max:255'],
            'description'    => ['nullable', 'string', 'max:2000'],
            'periode'        => ['nullable', 'string', 'max:50'],
            'partenaire_id'  => ['required', 'integer', 'exists:partenaires,id'],
            'fichiers'       => ['required', 'array', 'min:1'],
            'fichiers.*'     => ['file', 'mimes:csv,txt,xlsx,xls,json', 'max:20480'],
        ]);

        $uploadedFiles = $request->file('fichiers', []);
        $filesCount = count($uploadedFiles);
        $createdDataList = [];
        

        foreach ($uploadedFiles as $index => $file) {
            $path = $file->store('data_uploads', 'public');
            $extractedContent = FileContentExtractor::extract($file);

            $lineCount = null;
            if (in_array(strtolower($file->getClientOriginalExtension()), ['csv', 'txt'])) {
                $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                $lineCount = max(0, count($lines) - 1);
            }

            $baseRef = $validated['reference'] ?: 'DEP-' . date('Y') . '-' . strtoupper(Str::random(5));
            $ref = count($request->file('fichiers')) > 1 ? "{$baseRef}-" . ($index + 1) : $baseRef;

            $createdData = Data::create([
                'reference'      => $ref,
                'titre'          => $validated['titre'] . ' - ' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'description'    => $validated['description'] ?? null,
                'periode'        => $validated['periode'] ?? null,
                'partenaire_id'  => $validated['partenaire_id'],
                'fichier_path'   => $path,
                'fichier_nom'    => $file->getClientOriginalName(),
                'fichier_taille' => $file->getSize(),
                'extension'      => strtolower($file->getClientOriginalExtension()),
                'nombre_lignes'  => $lineCount,
                'statut'         => DataStatus::EN_ATTENTE->value,
                'user_id'        => Auth::id(),
                'contenu_indexe' => $extractedContent,
            ]);

            $createdDataList[] = $createdData;
        }

        // Déterminer le lien de destination :
        // - Si 1 seul fichier déposé -> lien direct vers sa page de détail (data.show)
        // - Si plusieurs fichiers déposés -> lien vers la liste des dépôts (data.index)
        $targetUrl = count($createdDataList) === 1
            ? route('data.show', $createdDataList[0])
            : route('data.index');

        $sender = Auth::user();
        $senderStructure = $sender->partenaireName->nom ?? __('data.create.not_defined');

        $admins = User::whereHas('roleName', function ($query) {
            $query->where('nom', 'admin');
        })->get();

        if ($admins->isNotEmpty() && $filesCount > 0) {
            Notification::send($admins, new NewFileTransferNotification(
                senderName: $sender->name,
                partnerName: $senderStructure,
                filesCount: $filesCount,
                transferUrl: $targetUrl
            ));
        }



        return redirect()
            ->route('data.index')
            ->with('success', __('Dépôt de données enregistré avec succès.'));
    }

    public function show(Data $data): View
    {
        $data->load(['partenaireName', 'userName', 'validatedBy']);
        $partenaires = Partenaire::orderBy('nom')->get(['id', 'nom']);

        // Aperçu des 10 premières lignes si c'est un fichier CSV/TXT
        $previewRows = [];
        if (in_array(strtolower($data->extension), ['csv', 'txt']) && Storage::disk('public')->exists($data->fichier_path)) {
            $fullPath = Storage::disk('public')->path($data->fichier_path);
            if (($handle = fopen($fullPath, 'r')) !== false) {
                $count = 0;
                while (($row = fgetcsv($handle, 1000, ';')) !== false && $count < 10) {
                    $previewRows[] = $row;
                    $count++;
                }
                fclose($handle);
            }
        }

        return view('data.show', compact('data', 'partenaires', 'previewRows'));
    }

    public function update(Request $request, Data $data): RedirectResponse
    {
        $validated = $request->validate([
            'reference'     => ['required', 'string', 'max:100', Rule::unique('data', 'reference')->ignore($data->id)],
            'titre'         => ['required', 'string', 'min:3', 'max:255'],
            'description'   => ['nullable', 'string', 'max:2000'],
            'periode'       => ['nullable', 'string', 'max:50'],
            'statut'        => ['required', Rule::enum(DataStatus::class)],
            'motif_rejet'   => [
                Rule::requiredIf((string) $request->input('statut') === (string) DataStatus::REJETE->value),
                'nullable',
                'string',
                'max:1000',
            ],
            'fichier'       => ['nullable', 'file', 'mimes:csv,txt,xlsx,xls,json', 'max:20480'],

        ], [
            'motif_rejet.required' => __('data.messages.rejection_reason_required'),
        ]);

        // Si le statut n'est pas "Rejeté", on force motif_rejet à null
        if ((string) $validated['statut'] !== (string) DataStatus::REJETE->value) {
            $validated['motif_rejet'] = null;
        }

        // Si un nouveau fichier est importer, on remplace l'ancien
        if ($request->hasFile('fichier')) {
            Storage::disk('public')->delete($data->fichier_path);
            $file = $request->file('fichier');
            $extractedContent = FileContentExtractor::extract($file);

            $lineCount = null;
            if (in_array(strtolower($file->getClientOriginalExtension()), ['csv', 'txt'])) {
                $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                $lineCount = max(0, count($lines) - 1);
            }

            $validated['fichier_path'] = $file->store('data_uploads', 'public');
            $validated['fichier_nom'] = $file->getClientOriginalName();
            $validated['fichier_taille'] = $file->getSize();
            $validated['extension'] = strtolower($file->getClientOriginalExtension());
            $validated['nombre_lignes'] = $lineCount;
            $validated['contenu_indexe'] = $extractedContent;
        }

        // Enregistre le validateur si le statut change vers Validé / Rejeté / Publié
        if ($validated['statut'] !== DataStatus::EN_ATTENTE->value) {
            $validated['validated_by'] = Auth::id();
            $validated['validated_at'] = now();
        }

        $data->update($validated);

        return redirect()
            ->route('data.show', $data)
            ->with('success',  __('data.messages.saved_success'));
    }

    public function download(Data $data)
    {
        if (! Storage::disk('public')->exists($data->fichier_path)) {
            return back()->withErrors(['fichier' => __('data.messages.file_not_found')]);
        }

        AuditLog::record(
            action: 'downloaded',
            model: $data,
            description: "Téléchargement du fichier {$data->fichier_nom} ({$data->reference})"
        );

        return Storage::disk('public')->download($data->fichier_path, $data->fichier_nom);
    }

    public function destroy(Data $data): RedirectResponse
    {
        $data->delete(); // Suppression douce (SoftDeletes)

        return redirect()
            ->route('data.index')
            ->with('success', __('data.messages.deposit_deleted_success'));
    }

    public function updateStatus(Request $request, Data $data): RedirectResponse
    {
        $validated = $request->validate([
            'statut'      => ['required', Rule::in([
                DataStatus::VALIDE->value,
                DataStatus::REJETE->value,
                DataStatus::PUBLIE->value,
            ])],
            'motif_rejet' => [
                Rule::requiredIf($request->input('statut') === DataStatus::REJETE->value),
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'motif_rejet.required' => __('data.messages.rejection_reason_required'),
        ]);

        $data->update([
            'statut'       => $validated['statut'],
            'motif_rejet'  => $validated['statut'] === DataStatus::REJETE->value
                ? $validated['motif_rejet']
                : null,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        $message = match ($validated['statut']) {
            DataStatus::VALIDE->value => __('data.messages.validated_success'),
            DataStatus::REJETE->value => __('data.messages.rejected_success'),
            DataStatus::PUBLIE->value => __('data.messages.published_success'),
        };

        return redirect()
            ->route('data.show', $data)
            ->with('success', $message);
    }
}
