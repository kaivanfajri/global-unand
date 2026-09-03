<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchKategori extends Model
{
    use HasFactory;
    protected $table = 'research_kategori';
    protected $filetable = [
        'id',
        'nama_kategori',
        'gambar',
        'deskripsi'
    ];
}
