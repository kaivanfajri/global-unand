<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Download extends Model
{
    use HasFactory;
    public function tampildata()
    {
        return DB::table('downloads')->orderBy('id', 'Desc')->get();
    }
    public function ShowData($id)
    {
        return DB::table('downloads')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('downloads')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('downloads')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('downloads')->where('id', $id)->update($data);
    }
}
