<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int $userId = null): array
    {
        // Récupère l'ID depuis le paramètre de route (contrôleur) ou depuis l'argument passé (Livewire)
        $id = $userId ?? $this->route('user')?->id ?? $this->route('user');

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('users', 'name')->ignore($id),
            ],
            'email' => [
                'required',
                'string',
                'max:1000',
            ],
            'password' => [
                'required',
                'string',
                'max:1000',
            ],
            'partenaire' => [
                'required',
                'string',
                'max:1000',
            ],
            'active' => [
                'boolean',
            ],
            'role' => [
                'required',
                'string',
                'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('user.attributes.name'),
            'email' => __('user.attributes.email'),
            'password' => __('user.attributes.password'),
            'partenaire' => __('user.attributes.partenaire'),
            'active' => __('user.attributes.active'),
            'role' => __('user.attributes.role'),
            'lang' => __('user.attributes.lang'),
        ];
    }

    public function messages(): array
    {

        return [
            'name.required' => __('user.messages.name_required'),
            'name.min' => __('user.messages.name_min'),
            'name.unique' => __('user.messages.name_unique'),
            'email.required' => __('user.messages.email_required'),
            'email.max' => __('user.messages.email_max'),
            'password.required' => __('user.messages.password_required'),
            'password.max' => __('user.messages.password_max'),
            'partenaire.required' => __('user.messages.partenaire_required'),
            'partenaire.max' => __('user.messages.partenaire_max'),
            'active.boolean' => __('user.messages.active_boolean'),
            'role.required' => __('user.messages.role_required'),
            'role.max' => __('user.messages.role_max'),
            'lang.required' => __('user.messages.lang_required'),
            'lang.max' => __('user.messages.lang_max'),
        ];
    }
}
