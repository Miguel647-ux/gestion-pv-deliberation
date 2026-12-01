<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isDa(); // Seul le DA peut gérer les utilisateurs
    }

    public function rules(): array
    {
        // Si on modifie un utilisateur, on récupère son ID pour ignorer son email actuel
        $userId = $this->route('user') ? $this->route('user')->id : null;

        return [
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password'   => [$userId ? 'nullable' : 'required', 'string', 'min:8'], // Obligatoire à la création, optionnel en modification
            'role'       => ['required', Rule::in(['da', 'cd'])],
            'program_id' => ['nullable', 'exists:programs,id', 'required_if:role,cd'],
        ];
    }
}