<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visimisi extends Model
{
    use HasFactory;
    public function tampildata()
    {
        return DB::table('visimisis')->orderBy('id', 'Desc')->get();
    }
    public function ShowData($id)
    {
        return DB::table('visimisis')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('visimisis')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('visimisis')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('visimisis')->where('id', $id)->update($data);
    }
}
