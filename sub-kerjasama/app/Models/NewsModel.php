<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsModel extends Model
{
	use HasFactory;
	protected $table = 'tb_news';
	protected $filetable = [
		'news_id',
		'user_id',
		'title',
		'content',
		'view',
		'thumbnail',
		'date',
		'ispublish'
	];
}
