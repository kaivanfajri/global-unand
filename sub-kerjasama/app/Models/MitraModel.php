<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraModel extends Model
{
	use HasFactory;
    public $timestamps = false;
	protected $table = 'tb_mitra';
	protected $filetable = [
		'id',
		'nama',
		'alamat',
		'telp',
		'website',
		'logo',
		'kriteriamitra_id',
		'negara_id',
		'email'
	];
}
