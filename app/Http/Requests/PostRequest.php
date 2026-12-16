<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $postId = $this->route('post')?->id;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'in:Berita,Pengumuman'],
            'ringkasan' => ['required', 'string'],
            'konten' => ['required', 'string'],
            'thumbnail_file' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
