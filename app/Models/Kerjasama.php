<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kerjasama extends Model
{
    use HasFactory;
    public function HitungData()
    {
        return DB::table('kerjasamas')->count();
    }
    public function tampildata()
    {
        return DB::table('kerjasamas')->orderBy('id', 'Desc')->get();
    }
    public function ShowData($id)
    {
        $dilihat = DB::table('Kerjasamas')
            ->where('id', $id)
            ->first()->dilihat;

        DB::table('Kerjasamas')->where('id', $id)->update(['dilihat' => ++$dilihat]);

        return DB::table('kerjasamas')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('kerjasamas')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('kerjasamas')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('kerjasamas')->where('id', $id)->update($data);
    }
}
