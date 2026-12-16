<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('study_program')?->id;
        return [
            'kode' => ['required', 'string', 'max:20', 'unique:study_programs,kode,' . $id],
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'string', 'in:D3,S1,S2'],
            'fakultas' => ['required', 'string', 'max:255'],
            'akreditasi' => ['nullable', 'string', 'max:10'],
            'deskripsi' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'urutan' => ['required', 'integer', 'min:0'],
        ];
    }
}
