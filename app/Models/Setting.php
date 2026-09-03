<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;
    public function tampildata()
    {
        return DB::table('settings')->orderBy('id', 'Desc')->get();
    }
    public function tampildata1()
    {
        return DB::table('settings')->orderBy('id', 'asc')->get();
    }
    public function ShowData($id)
    {
        return DB::table('settings')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('settings')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('settings')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('settings')->where('id', $id)->update($data);
    }
}
