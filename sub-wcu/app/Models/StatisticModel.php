<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatisticModel extends Model
{
    use HasFactory;
	protected $table = 'tb_statistic';
	protected $filetable = [
		'statistic_id',
		'ip',
		'date'
	];
}
