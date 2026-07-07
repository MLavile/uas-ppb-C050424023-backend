<?php

namespace App\Http\Requests\Registration;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'seminar_id' => 'required|integer|exists:seminars,id',
            'notes'      => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'seminar_id.required' => 'Seminar wajib dipilih',
            'seminar_id.exists'   => 'Seminar tidak ditemukan',
            'notes.max'           => 'Catatan maksimal 500 karakter',
        ];
    }
}
