<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProdukImage extends Model
{
    public function TampilData()
    {
        return DB::table('produk_images')
        ->select('*', 'produk_images.id as id')
        ->join('produks', 'produk_images.produk_id', '=', 'produks.id')
        ->get();
    }

    public function DetailData($id)
    {
        return DB::table('produk_images')
        ->select('*', 'produk_images.id as id')
        ->join('produks', 'produk_images.produk_id', '=', 'produks.id')
        ->where('produk_images.id', $id)
        ->first();
    }

    public function TambahData($data)
    {
        DB::table('produk_images')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('produk_images')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('produk_images')->where('id', $id)->delete();
    }
}
