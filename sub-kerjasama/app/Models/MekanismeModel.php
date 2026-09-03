<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MekanismeModel extends Model
{
	use HasFactory;
	protected $table = 'tb_mekanisme';
	protected $filetable = [
		'mekanisme_id',
		'pengajuan',
		'mou',
		'moa'
	];
}
