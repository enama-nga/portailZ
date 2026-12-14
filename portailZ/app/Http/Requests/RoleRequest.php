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
            'nom' => __('nom'),
            'description' => __('description'),
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => __('The role nom is required.'),
            'nom.min' => __('The role nom must be at least :min characters.'),
            'nom.unique' => __('This role nom already exists.'),
            'description.max' => __('The description may not be greater than :max characters.'),
        ];
    }
}
