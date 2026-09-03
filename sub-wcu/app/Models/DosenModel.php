<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class DosenModel extends Model
{
    use HasFactory;
    protected $table = 'tb_dosen';
    protected $fillable = [
        'nidn',
        'nama',
        'email',
        'password',
        'id_fakultas',
        'id_jurusan',
        'foto',
        'paragraf1',
        'paragraf2',
        'paragraf3',
        'paragraf4',
    ];

    use Notifiable;
}
