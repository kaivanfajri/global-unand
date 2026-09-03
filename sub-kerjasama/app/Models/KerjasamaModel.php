<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KerjasamaModel extends Model
{
	use HasFactory;
	protected $table = 'tb_kerjasamapage';
	protected $filetable = [
		'kerjasama_id',
		'deskripsi',
	];
}
