<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PimpinanModel extends Model
{
	use HasFactory;
	protected $table = 'tb_pimpinan';
	protected $filetable = [
		'pimpinan_id',
		'nama',
		'jabatan',
		'thumbnail',
		'prioritas'
	];
}
