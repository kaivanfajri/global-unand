<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagesModel extends Model
{
    use HasFactory;
	protected $table = 'tb_pages';
	protected $filetable = [
		'pages_id',
		'user_id',
		'navbar_id',
		'title',
		'content',
		'view',
		'thumbnail',
		'date'
	];
}
