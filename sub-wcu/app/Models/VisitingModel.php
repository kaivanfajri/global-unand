<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitingModel extends Model
{
   use HasFactory;
	protected $table = 'tb_visiting';
	protected $filetable = [
		'visiting_id',
		'title',
		'content',
    	'file'
	];
}
