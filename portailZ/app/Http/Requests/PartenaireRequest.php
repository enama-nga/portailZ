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
            'nom' => __('nom'),
            'description' => __('description'),
            'secteur' => __('secteur'),
            'status' => __('status'),
            'pointsfocaux' => __('pointsfocaux'),
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => __('The partenaire nom is required.'),
            'nom.min' => __('The partenaire nom must be at least :min characters.'),
            'nom.unique' => __('This partenaire nom already exists.'),
            'description.max' => __('The description may not be greater than :max characters.'),
            'secteur.required' => __('The secteur is required.'),
            'secteur.max' => __('The secteur may not be greater than :max characters.'),
            'status.required' => __('The status is required.'),
            'status.max' => __('The status may not be greater than :max characters.'),
            'pointsfocaux.max' => __('The pointsfocaux may not be greater than :max characters.'),
        ];
    }
}
