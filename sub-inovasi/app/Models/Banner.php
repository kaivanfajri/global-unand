<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    public function TampilData()
    {
        return DB::table('banners')->get();
    }

    public function DetailData($id)
    {
        return DB::table('banners')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('banners')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('banners')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('banners')->where('id', $id)->delete();
    }
}
