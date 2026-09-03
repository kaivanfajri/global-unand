<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visit extends Model
{
    protected $fillable = [
        'view',
        'tglview'
    ];
    public function HitungPengujung()
    {
        $date = now()->format('Y-m-d');
        $visitlog = DB::table('visits')->where('tglview', $date)->first();
        $visitview = $visitlog ? $visitlog->view : 0;
    }

}
