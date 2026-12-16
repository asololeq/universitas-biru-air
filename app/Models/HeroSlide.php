<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    /** @use HasFactory<\Database\Factories\HeroSlideFactory> */
    use HasFactory;

    protected $fillable = ['badge', 'title', 'subtitle', 'cta_label', 'cta_url', 'secondary_label', 'secondary_url', 'accent_icon', 'gradient', 'urutan', 'is_published'];
}
