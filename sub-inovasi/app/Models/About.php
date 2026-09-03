<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class About extends Model
{
    public function TampilData()
    {
        return DB::table('abouts')->get();
    }

    public function DetailData($id)
    {
        return DB::table('abouts')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('abouts')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('abouts')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('abouts')->where('id', $id)->delete();
    }
}
