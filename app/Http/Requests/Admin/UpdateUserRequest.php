<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'name'      => 'sometimes|required|string|min:2|max:100',
            'email'     => ['sometimes', 'required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password'  => 'nullable|string|min:8',
            'role'      => ['sometimes', 'required', Rule::in(['admin', 'panitia', 'mahasiswa'])],
            'nim'       => ['nullable', 'string', 'min:5', 'max:20', Rule::unique('users', 'nim')->ignore($userId)],
            'phone'     => 'nullable|string|min:10|max:15',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
