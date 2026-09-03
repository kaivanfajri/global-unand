<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchModel extends Model
{
    use HasFactory;
    protected $table = 'research';
    protected $filetable = [
        'id',
        'id_kategori',
        'title',
        'content',
        'gambar',
        'tanggal',
    ];
}
