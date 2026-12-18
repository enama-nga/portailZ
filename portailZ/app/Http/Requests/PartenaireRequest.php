<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartenaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $partenaireId = null): array
    {
        // Récupère l'ID depuis le paramètre de route (contrôleur) ou depuis l'argument passé (Livewire)
        $id = $partenaireId ?? $this->route('partenaire')?->id ?? $this->route('partenaire');

        return [
            'nom' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('partenaires', 'nom')->ignore($id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'secteur' => [
                'required',
                'string',
                'max:1000',
            ],
            'status' => [
                'required',
                'string',
                'max:1000',
            ],
            'pointsfocaux' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => __('partenaire.attributes.nom'),
            'description' => __('partenaire.attributes.description'),
            'secteur' => __('partenaire.attributes.secteur'),
            'status' => __('partenaire.attributes.status'),
            'pointsfocaux' => __('partenaire.attributes.pointsfocaux'),
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => __('partenaire.messages.nom_required'),
            'nom.min' => __('partenaire.messages.nom_min'),
            'nom.unique' => __('partenaire.messages.nom_unique'),
            'description.max' => __('partenaire.messages.description_max'),
            'secteur.required' => __('partenaire.messages.secteur_required'),
            'secteur.max' => __('partenaire.messages.secteur_max'),
            'status.required' => __('partenaire.messages.status_required'),
            'status.max' => __('partenaire.messages.status_max'),
            'pointsfocaux.max' => __('partenaire.messages.pointsfocaux_max'),
        ];
    }
}
