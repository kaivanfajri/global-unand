<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TentangKamiModel extends Model
{
	use HasFactory;
	protected $table = 'tb_tentangkami';
	protected $filetable = [
		'tentangkami_id',
		'bksdm',
		'skrektor',
		'tujuan'
	];
}
