<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    public function TampilData()
    {
        return DB::table('settings')->get();
    }

    public function DetailData($id)
    {
        return DB::table('settings')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('settings')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('settings')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('settings')->where('id', $id)->delete();
    }
}
