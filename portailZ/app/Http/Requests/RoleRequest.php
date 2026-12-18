<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $roleId = null): array
    {
        // Récupère l'ID depuis le paramètre de route (contrôleur) ou depuis l'argument passé (Livewire)
        $id = $roleId ?? $this->route('role')?->id ?? $this->route('role');

        return [
            'nom' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('roles', 'nom')->ignore($id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => __('role.attributes.nom'),
            'description' => __('role.attributes.description'),
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => __('role.messages.nom_required'),
            'nom.min' => __('role.messages.nom_min'),
            'nom.unique' => __('role.messages.nom_unique'),
            'description.max' => __('role.messages.description_max'),
        ];
    }
}
