<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class About extends Model
{
    use HasFactory;
    public function tampildata()
    {
        return DB::table('abouts')->orderBy('id', 'Desc')->get();
    }
    public function ShowData($id)
    {
        return DB::table('abouts')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('abouts')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('abouts')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('abouts')->where('id', $id)->update($data);
    }
}
