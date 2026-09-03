<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Panduan extends Model
{
    use HasFactory;
    public function tampildata()
    {
        return DB::table('panduans')->orderBy('id', 'Desc')->get();
    }
    public function ShowData($id)
    {
        return DB::table('panduans')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('panduans')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('panduans')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('panduans')->where('id', $id)->update($data);
    }
}
