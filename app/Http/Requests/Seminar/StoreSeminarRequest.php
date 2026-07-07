<?php

namespace App\Http\Requests\Seminar;

use App\Models\Seminar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSeminarRequest extends FormRequest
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
            'title'       => 'required|string|min:5|max:200',
            'description' => 'required|string|min:20',
            'speaker'     => 'required|string|min:3|max:150',
            'location'    => 'required|string|min:3|max:200',
            'date'        => 'required|date|after_or_equal:today',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'quota'       => 'required|integer|min:1|max:10000',
            'category'    => ['required', 'string', Rule::in(Seminar::CATEGORIES)],
            'status'      => ['sometimes', Rule::in([Seminar::STATUS_DRAFT, Seminar::STATUS_OPEN])],
            'poster'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul seminar wajib diisi',
            'description.required' => 'Deskripsi seminar wajib diisi',
            'description.min'      => 'Deskripsi minimal 20 karakter',
            'speaker.required'     => 'Nama pemateri wajib diisi',
            'location.required'    => 'Lokasi seminar wajib diisi',
            'date.required'        => 'Tanggal seminar wajib diisi',
            'date.after_or_equal'  => 'Tanggal seminar tidak boleh di masa lalu',
            'start_time.required'  => 'Waktu mulai wajib diisi',
            'end_time.required'    => 'Waktu selesai wajib diisi',
            'end_time.after'       => 'Waktu selesai harus setelah waktu mulai',
            'quota.required'       => 'Kuota peserta wajib diisi',
            'quota.min'            => 'Kuota minimal 1 peserta',
            'category.required'    => 'Kategori seminar wajib dipilih',
            'category.in'          => 'Kategori tidak valid',
            'poster.image'         => 'File poster harus berupa gambar',
            'poster.max'           => 'Ukuran poster maksimal 5MB',
        ];
    }
}
