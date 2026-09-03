<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    public function TampilData()
    {
        return DB::table('menus')->get();
    }

    public function DetailData($id)
    {
        return DB::table('menus')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('menus')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('menus')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('menus')->where('id', $id)->delete();
    }
}
