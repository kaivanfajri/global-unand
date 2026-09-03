<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountryModel extends Model
{
 	use HasFactory;
	protected $table = 'tb_country';
	protected $filetable = [
		'country_id',
		'title',
		'thumbnail',
   		'link'
	];
}
