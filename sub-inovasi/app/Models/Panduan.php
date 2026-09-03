<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Panduan extends Model
{
    public function TampilData()
    {
        return DB::table('panduans')->get();
    }

    public function DetailData($id)
    {
        return DB::table('panduans')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('panduans')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('panduans')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('panduans')->where('id', $id)->delete();
    }
}
