<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqModel extends Model
{
	use HasFactory;
	protected $table = 'tb_faq';
	protected $filetable = [
		'faq_id',
		'pertanyaan',
		'jawaban',
		'lang'
	];
}
