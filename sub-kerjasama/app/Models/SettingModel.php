<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingModel extends Model
{
   use HasFactory;
	protected $table = 'tb_setting';
	protected $filetable = [
		'setting_id',
		'alamat',
		'map',
		'phone',
		'email',
		'intagram',
		'facebook',
		'whatsapp',
		'youtube',
		'logo'
	];
}
