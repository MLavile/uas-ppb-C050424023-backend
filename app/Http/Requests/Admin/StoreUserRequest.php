<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|min:2|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => ['required', Rule::in(['admin', 'panitia', 'mahasiswa'])],
            'nim'      => 'nullable|string|min:5|max:20|unique:users,nim',
            'phone'    => 'nullable|string|min:10|max:15',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email sudah terdaftar',
            'nim.unique'   => 'NIM sudah terdaftar',
            'role.in'      => 'Role tidak valid',
        ];
    }
}
