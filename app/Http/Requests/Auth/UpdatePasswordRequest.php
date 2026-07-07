<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'current_password'          => 'required|string',
            'new_password'              => 'required|string|min:8|confirmed|different:current_password',
            'new_password_confirmation' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'new_password.different'  => 'Password baru tidak boleh sama dengan password lama',
            'new_password.confirmed'  => 'Konfirmasi password baru tidak sesuai',
        ];
    }
}
