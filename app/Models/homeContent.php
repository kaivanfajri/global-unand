<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class homeContent extends Model
{
    use HasFactory;
    protected $table = 'home_content';
    protected $filetable = [
        'id',
        'content'

    ];

    public function DeleteData($id)
    {
        DB::table('home_content')->where('id', $id)->delete();
    }

}
