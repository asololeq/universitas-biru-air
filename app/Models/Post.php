<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'judul', 'slug', 'kategori', 'ringkasan', 'konten', 'thumbnail', 'is_published', 'published_at'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
