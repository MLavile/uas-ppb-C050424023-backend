<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'                  => 'required|string|min:2|max:100',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|string|min:8|confirmed',
            'nim'                   => 'required|string|min:5|max:20|unique:users,nim',
            'phone'                 => 'nullable|string|min:10|max:15',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'          => 'Nama wajib diisi',
            'email.required'         => 'Email wajib diisi',
            'email.unique'           => 'Email sudah terdaftar',
            'password.required'      => 'Password wajib diisi',
            'password.min'           => 'Password minimal 8 karakter',
            'password.confirmed'     => 'Konfirmasi password tidak sesuai',
            'nim.required'           => 'NIM wajib diisi',
            'nim.unique'             => 'NIM sudah terdaftar',
        ];
    }
}
