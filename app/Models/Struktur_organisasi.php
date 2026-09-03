<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Struktur_organisasi extends Model
{
    use HasFactory;
    public function tampildata()
    {
        return DB::table('struktur_organisasis')
        ->orderBy('id', 'Desc')
        ->first();


    }
    public function ShowData($id)
    {
        return DB::table('struktur_organisasis')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('struktur_organisasis')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('struktur_organisasis')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('struktur_organisasis')->where('id', $id)->update($data);
    }
}
