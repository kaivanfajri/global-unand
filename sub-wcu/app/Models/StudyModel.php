<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyModel extends Model
{
    use HasFactory;
	protected $table = 'tb_study';
	protected $filetable = [
		'study_id',
		'title',
		'thumbnail',
   		'link',    
		'information'
	];
}
