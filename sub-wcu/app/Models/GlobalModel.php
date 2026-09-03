<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalModel extends Model
{
   	protected $table = 'tb_global';
	protected $filetable = [
		'global_id',
		'title',
   		'link'
    
	];
}
