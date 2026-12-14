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
            'reference' => __('reference'),
            'titre' => __('titre'),
            'description' => __('description'),
            'fichier_nom' => __('fichier nom'),
            'fichier_taille' => __('fichier taille'),
            'extension' => __('extension'),
            'nombre_lignes' => __('nombre lignes'),
            'periode' => __('periode'),
            'statut' => __('statut'),
            'motif_rejet' => __('motif rejet'),
            'partenaire_id' => __('partenaire id'),
            'user_id' => __('user id'),
        ];
    }

    public function messages(): array
    {
        return [
            'reference.required' => __('The data reference is required.'),
            'reference.min' => __('The data reference must be at least :min characters.'),
            'reference.unique' => __('This data reference already exists.'),
            'titre.required' => __('The titre is required.'),
            'titre.max' => __('The titre may not be greater than :max characters.'),
            'description.max' => __('The description may not be greater than :max characters.'),
            'fichier_nom.required' => __('The fichier nom is required.'),
            'fichier_nom.max' => __('The fichier nom may not be greater than :max characters.'),
            'fichier_taille.required' => __('The fichier taille is required.'),
            'fichier_taille.max' => __('The fichier taille may not be greater than :max characters.'),
            'extension.required' => __('The extension is required.'),
            'extension.max' => __('The extension may not be greater than :max characters.'),
            'nombre_lignes.required' => __('The nombre lignes is required.'),
            'nombre_lignes.max' => __('The nombre lignes may not be greater than :max characters.'),
            'periode.required' => __('The periode is required.'),
            'periode.max' => __('The periode may not be greater than :max characters.'),
            'statut.required' => __('The statut is required.'),
            'statut.max' => __('The statut may not be greater than :max characters.'),
            'motif_rejet.required' => __('The motif rejet is required.'),
            'motif_rejet.max' => __('The motif rejet may not be greater than :max characters.'),
            'partenaire_id.required' => __('The partenaire id is required.'),
            'partenaire_id.max' => __('The partenaire id may not be greater than :max characters.'),
            'user_id.required' => __('The user id is required.'),
            'user_id.max' => __('The user id may not be greater than :max characters.'),
        ];
    }
}
