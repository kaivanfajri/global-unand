<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    public function HitungProduk()
    {
        return DB::table('produks')->count();
    }

    public function TampilGambarProduk1($slug)
    {
        return DB::table('produks')
        ->select('*', 'produks.slug as slug')
        ->join('produk_images', 'produks.id', '=', 'produk_images.produk_id')
        ->where('produks.slug', $slug)->orderBy('produk_images.id', 'asc')->limit(1)
        ->get();
    }

    public function TampilGambarProduk($slug)
    {
        return DB::table('produks')
        ->select('*', 'produks.slug as slug')
        ->join('produk_images', 'produks.id', '=', 'produk_images.produk_id')
        ->where('produks.slug', $slug)->orderBy('produk_images.id')->limit(4)->offset(1)
        ->get();
    }

    public function TampilDataImages()
    {
        return DB::table('produks')
        ->select('*', 'produks.id as id')
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
        ->join('produk_images', function ($join) {
            $join->on('produks.id', '=', 'produk_images.produk_id')
                ->whereRaw('produk_images.id = (SELECT MIN(id) FROM produk_images WHERE produk_id = produks.id)');
        })
        ->orderBy('produks.id', 'desc')
        ->limit(8)
        ->get();
    }

    public function TampilDataBanyakDilihat()
    {
        return DB::table('produks')
        ->select('*', 'produks.id as id')
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
        ->join('produk_images', function ($join) {
            $join->on('produks.id', '=', 'produk_images.produk_id')
                ->whereRaw('produk_images.id = (SELECT MIN(id) FROM produk_images WHERE produk_id = produks.id)');
        })
        ->orderBy('view_produk', 'desc')->limit(3)
        ->get();
    }

    public function TampilData()
    {
        return DB::table('produks')
        ->select('*', 'produks.id as id')
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
        ->get();
    }

    public function Tampil4Data()
    {
        return DB::table('produks')
        ->select('*', 'produks.id as id')
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
        ->join('produk_images', function ($join) {
            $join->on('produks.id', '=', 'produk_images.produk_id')
                ->whereRaw('produk_images.id = (SELECT MIN(id) FROM produk_images WHERE produk_id = produks.id)');
        })
        ->orderBy('produks.id', 'desc')
        ->limit(4)
        ->get();
    }

    public function ViewProduk($slug)
    {
        $view_produk = DB::table('produks')
        ->where('slug', $slug)
        ->first()->view_produk;

        DB::table('produks')->where('slug', $slug)->update(['view_produk' => ++$view_produk]);

        return DB::table('produks')
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
        ->where('produks.slug', $slug)
        ->first();
    }

    public function DetailData($id)
    {
        return DB::table('produks')
        ->select('*', 'produks.id as id')
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
        ->where('produks.id', $id)
        ->first();
    }

    public function TambahData($data)
    {
        DB::table('produks')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('produks')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('produks')->where('id', $id)->delete();
    }
}
