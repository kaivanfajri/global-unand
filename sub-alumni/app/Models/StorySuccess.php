<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StorySuccess extends Model
{
    use HasFactory;

    protected $fillable = [
        "tanggal_publish",
        "judul",
        "slug",
        "penulis",
        "dilihat",
        "konten",
        "image",
    ];
}
