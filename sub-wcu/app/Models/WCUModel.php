<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WCUModel extends Model
{
	use HasFactory;
	protected $table = 'tb_wcu';
	protected $filetable = [
		'wcu_id',
		'section_1',
		'section_2',
		'section_3',
		'thumbnail'
	];
}
