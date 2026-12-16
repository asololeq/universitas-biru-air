<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kapasitas' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'urutan' => ['required', 'integer', 'min:0'],
        ];
    }
}
