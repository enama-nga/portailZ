<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnvironmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $environmentId = null): array
    {
        // Récupère l'ID depuis le paramètre de route (contrôleur) ou depuis l'argument passé (Livewire)
        $id = $environmentId ?? $this->route('environment')?->id ?? $this->route('environment');
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('environments', 'name')->ignore($id),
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
            'name' => __('name'),
            'description' => __('description'),
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The environment name is required.'),
            'name.min' => __('The environment name must be at least :min characters.'),
            'name.unique' => __('This environment name already exists.'),
            'description.max' => __('The description may not be greater than :max characters.'),
        ];
    }
}
