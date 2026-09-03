<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrukturModel extends Model
{
	use HasFactory;
	protected $table = 'tb_struktur';
	protected $filetable = [
		'struktur_id',
		'thumbnail',
	];
}
