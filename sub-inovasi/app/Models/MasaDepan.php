<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MasaDepan extends Model
{
    public function TampilData()
    {
        return DB::table('masa_depans')->get();
    }

    public function DetailData($id)
    {
        return DB::table('masa_depans')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('masa_depans')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('masa_depans')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('masa_depans')->where('id', $id)->delete();
    }
}
