<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kegiatan extends Model
{
    use HasFactory;
    public function HitungData()
    {
        return DB::table('kegiatans')->count();
    }
    public function tampildata()
    {
        return DB::table('kegiatans')->orderBy('id', 'Desc')->get();
    }

    public function TampilDataUpcoming()
    {
        $today = Carbon::now()->format('Y-m-d');

        return DB::table('kegiatans')
            ->where('tanggal', '>', $today)
            ->orderBy('tanggal', 'asc')
            ->limit(1)
            ->get();
    }

    public function TampilDataSlide1()
    {
        return DB::table('kegiatans')
            ->orderBy('id', 'desc')
            ->limit(4)
            ->get();
    }
    public function TampilDataSlide2()
    {
        return DB::table('kegiatans')
            ->orderBy('id', 'desc')
            ->limit(4)
            ->skip(4)
            ->get();
    }
    public function TampilDatapopuler()
    {
        return DB::table('kegiatans')
            ->orderBy('dilihat', 'desc')
            ->limit(7)
            ->get();
    }


    public function ShowData($id)
    {
        $dilihat = DB::table('kegiatans')
            ->where('id', $id)
            ->first()->dilihat;

        DB::table('kegiatans')->where('id', $id)->update(['dilihat' => ++$dilihat]);

        return DB::table('kegiatans')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('kegiatans')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('kegiatans')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('kegiatans')->where('id', $id)->update($data);
    }
}
