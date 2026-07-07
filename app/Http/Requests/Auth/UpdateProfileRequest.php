<?php
// app/Http/Requests/Auth/UpdateProfileRequest.php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'  => 'sometimes|required|string|min:2|max:100',
            'phone' => 'nullable|string|min:10|max:15',
        ];
    }
}
