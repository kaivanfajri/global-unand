<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Keahlian extends Model
{
    public function TampilData()
    {
        return DB::table('keahlians')->get();
    }

    public function DetailData($id)
    {
        return DB::table('keahlians')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('keahlians')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('keahlians')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('keahlians')->where('id', $id)->delete();
    }
}
