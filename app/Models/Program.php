<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Program extends Model
{
    use HasFactory;
    public function HitungData()
    {
        return DB::table('programs')->count();
    }
    public function tampildata()
    {
        return DB::table('programs')->orderBy('id', 'Desc')->get();
    }

    public function TampilDataSlide1()
    {
        return DB::table('programs')
            ->orderBy('id', 'desc')
            ->limit(4)
            ->get();
    }
    public function TampilDataSlide2()
    {
        return DB::table('programs')
            ->orderBy('id', 'desc')
            ->limit(4)
            ->skip(4)
            ->get();
    }
    public function TampilDatapopuler()
    {
        return DB::table('programs')
            ->orderBy('dilihat', 'desc')
            ->limit(5)
            ->get();
    }

    public function ShowData($id)
    {
        $dilihat = DB::table('programs')
            ->where('id', $id)
            ->first()->dilihat;

        DB::table('programs')->where('id', $id)->update(['dilihat' => ++$dilihat]);

        return DB::table('programs')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('programs')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('programs')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('programs')->where('id', $id)->update($data);
    }
}
