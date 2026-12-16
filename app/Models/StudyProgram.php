<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    /** @use HasFactory<\Database\Factories\StudyProgramFactory> */
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'jenjang', 'fakultas', 'akreditasi', 'deskripsi', 'icon', 'urutan'];
}
