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
            'lang' => [
                'required',
                'string',
                'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('name'),
            'email' => __('email'),
            'password' => __('password'),
            'partenaire' => __('partenaire'),
            'active' => __('active'),
            'role' => __('role'),
            'lang' => __('lang'),
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The user name is required.'),
            'name.min' => __('The user name must be at least :min characters.'),
            'name.unique' => __('This user name already exists.'),
            'email.required' => __('The email is required.'),
            'email.max' => __('The email may not be greater than :max characters.'),
            'password.required' => __('The password is required.'),
            'password.max' => __('The password may not be greater than :max characters.'),
            'partenaire.required' => __('The partenaire is required.'),
            'partenaire.max' => __('The partenaire may not be greater than :max characters.'),
            'active.boolean' => __('The active field must be true or false.'),
            'role.required' => __('The role is required.'),
            'role.max' => __('The role may not be greater than :max characters.'),
            'lang.required' => __('The lang is required.'),
            'lang.max' => __('The lang may not be greater than :max characters.'),
        ];
    }
}
