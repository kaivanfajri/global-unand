<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Navbar extends Model
{
    use HasFactory;
    public function tampildata($only_parrent = false)
    {
        if ($only_parrent) {
            return DB::table('navbars')->where('parent_id', null)->orderBy('id', 'Desc')->get();
        }
        return DB::table('navbars')->orderBy('id', 'Desc')->get();
    }

    public function ShowData($id)
    {
        return DB::table('navbars')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('navbars')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('navbars')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('navbars')->where('id', $id)->update($data);
    }
}
