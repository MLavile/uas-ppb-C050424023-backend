<?php

namespace App\Http\Requests\Seminar;

use App\Models\Seminar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeminarRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        if ($this->has('category')) {
            $this->merge(['category' => strtolower($this->input('category'))]);
        }
    }

    public function rules(): array
    {
        return [
            'title'       => 'sometimes|required|string|min:5|max:200',
            'description' => 'sometimes|required|string|min:20',
            'speaker'     => 'sometimes|required|string|min:3|max:150',
            'location'    => 'sometimes|required|string|min:3|max:200',
            'date'        => 'sometimes|required|date',
            'start_time'  => 'sometimes|required|date_format:H:i',
            'end_time'    => 'sometimes|required|date_format:H:i',
            'quota'       => 'sometimes|required|integer|min:1|max:10000',
            'category'    => ['sometimes', 'required', 'string', Rule::in(Seminar::CATEGORIES)],
            'status'      => ['sometimes', Rule::in([
                Seminar::STATUS_DRAFT,
                Seminar::STATUS_OPEN,
                Seminar::STATUS_CLOSED,
                Seminar::STATUS_CANCELLED,
            ])],
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }
}
