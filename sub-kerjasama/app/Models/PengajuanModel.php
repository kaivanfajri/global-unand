<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanModel extends Model
{
	use HasFactory;
	protected $table = 'tb_pengajuan';
	protected $filetable = [
		'pengajuan_id',
		'nomordokumen',
		'judulkerjasama',
		'deskripsi',
		'tglawal',
		'tglberakhir',
		'instansi',
		'dokumen',
	];
}
