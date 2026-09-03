<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    public function TampilData()
    {
        return DB::table('clients')->get();
    }

    public function DetailData($id)
    {
        return DB::table('clients')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('clients')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('clients')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('clients')->where('id', $id)->delete();
    }
}
