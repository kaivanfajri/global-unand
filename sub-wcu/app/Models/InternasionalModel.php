<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternasionalModel extends Model
{
	use HasFactory;
	protected $table = 'tb_internasional';
	protected $filetable = [
		'internasional_id',
		'title',
		'thumbnail',
   		'link'
	];
}
