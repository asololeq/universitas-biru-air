<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'urutan' => ['required', 'integer', 'min:0'],
        ];
    }
}
