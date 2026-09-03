<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $fillable = [
        "jenis_kelamin",
        "foto",
        "nama_lengkap",
        "telp",
        "email",
        "fakultas",
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'admin_id');
    }
}
