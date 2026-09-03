<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoldProfileModel extends Model
{
    use HasFactory;
    protected $table = 'tb_gold_profile';
	protected $filetable = [
		'gold_profil_id',
		'gallery',
		'deskription',
   		'contact_detail',
   		'social_media'
    
	];
}
