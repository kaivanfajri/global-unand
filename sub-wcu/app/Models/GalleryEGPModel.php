<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryEGPModel extends Model
{
    use HasFactory;
    protected $table = 'tb_gallery';
	protected $filetable = [
		'gallery_id',
		'file'
	];
}
