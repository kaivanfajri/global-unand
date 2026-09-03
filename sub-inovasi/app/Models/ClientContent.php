<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientContent extends Model
{
    use HasFactory;
    protected $table = 'client_contents';
    protected $fillable = [
        'title',
        'deskripsi',
    ];
}
