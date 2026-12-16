<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inisial' => ['required', 'string', 'max:5'],
            'nama' => ['required', 'string', 'max:255'],
            'peran' => ['required', 'string', 'max:100'],
            'kutipan' => ['required', 'string'],
            'urutan' => ['required', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
