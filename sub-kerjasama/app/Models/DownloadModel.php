<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DownloadModel extends Model
{
	use HasFactory;
	protected $table = 'tb_downloadtemplate';
	protected $filetable = [
		'download_id',
		'user_id',
		'title',
		'url',
		'thumbnail'
	];
}
