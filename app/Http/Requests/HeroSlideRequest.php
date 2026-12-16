<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'badge' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string'],
            'cta_label' => ['required', 'string', 'max:50'],
            'cta_url' => ['required', 'string', 'max:255'],
            'secondary_label' => ['nullable', 'string', 'max:50'],
            'secondary_url' => ['nullable', 'string', 'max:255'],
            'accent_icon' => ['nullable', 'string', 'max:50'],
            'gradient' => ['nullable', 'string', 'max:100'],
            'urutan' => ['required', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
