<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $dataId = null): array
    {
        // Récupère l'ID depuis le paramètre de route (contrôleur) ou depuis l'argument passé (Livewire)
        $id = $dataId ?? $this->route('data')?->id ?? $this->route('data');

        return [
            'reference' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('data', 'reference')->ignore($id),
            ],
            'titre' => [
                'required',
                'string',
                'max:1000',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'fichier_nom' => [
                'required',
                'string',
                'max:1000',
            ],
            'fichier_taille' => [
                'required',
                'integer',
                'max:1000',
            ],
            'extension' => [
                'required',
                'string',
                'max:1000',
            ],
            'nombre_lignes' => [
                'required',
                'integer',
                'max:1000',
            ],
            'periode' => [
                'required',
                'string',
                'max:1000',
            ],
            'statut' => [
                'required',
                'string',
                'max:1000',
            ],
            'motif_rejet' => [
                'required',
                'string',
                'max:2000',
            ],
            'partenaire_id' => [
                'required',
                'integer',
                'max:1000',
            ],
            'user_id' => [
                'required',
                'integer',
                'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'reference' => __('data.attributes.reference'),
            'titre' => __('data.attributes.titre'),
            'description' => __('data.attributes.description'),
            'fichier_nom' => __('data.attributes.fichier_nom'),
            'fichier_taille' => __('data.attributes.fichier_taille'),
            'extension' => __('data.attributes.extension'),
            'nombre_lignes' => __('data.attributes.nombre_lignes'),
            'periode' => __('data.attributes.periode'),
            'statut' => __('data.attributes.statut'),
            'motif_rejet' => __('data.attributes.motif_rejet'),
            'partenaire_id' => __('data.attributes.partenaire_id'),
            'user_id' => __('data.attributes.user_id'),
        ];
        
    }

    public function messages(): array
    {
        return [
            'reference.required' => __('data.messages.reference_required'),
            'reference.min' => __('data.messages.reference_min'),
            'reference.unique' => __('data.messages.reference_unique'),
            'titre.required' => __('data.messages.titre_required'),
            'titre.max' => __('data.messages.titre_max'),
            'description.max' => __('data.messages.description_max'),
            'fichier_nom.required' => __('data.messages.fichier_nom_required'),
            'fichier_nom.max' => __('data.messages.fichier_nom_max'),
            'fichier_taille.required' => __('data.messages.fichier_taille_required'),
            'fichier_taille.max' => __('data.messages.fichier_taille_max'),
            'extension.required' => __('data.messages.extension_required'),
            'extension.max' => __('data.messages.extension_max'),
            'nombre_lignes.required' => __('data.messages.nombre_lignes_required'),
            'nombre_lignes.max' => __('data.messages.nombre_lignes_max'),
            'periode.required' => __('data.messages.periode_required'),
            'periode.max' => __('data.messages.periode_max'),
            'statut.required' => __('data.messages.statut_required'),
            'statut.max' => __('data.messages.statut_max'),
            'motif_rejet.required' => __('data.messages.motif_rejet_required'),
            'motif_rejet.max' => __('data.messages.motif_rejet_max'),
            'partenaire_id.required' => __('data.messages.partenaire_id_required'),
            'partenaire_id.max' => __('data.messages.partenaire_id_max'),
            'user_id.required' => __('data.messages.user_id_required'),
            'user_id.max' => __('data.messages.user_id_max'),
        ];
    }
}
