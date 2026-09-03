<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
     use HasFactory;
      protected $table = 'tb_user';
    protected $filetable = [
        'username',
      	'password',
		'nama_lengkap',
		'no_telp',
		'level_user' ,
		'status'
	];
}
