<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RangkingModel extends Model
{
    use HasFactory;
	protected $table = 'tb_rangking';
	protected $filetable = [
		'rangking_id',
		'title',
		'thumbnail',
		'rangking'
	];
}
