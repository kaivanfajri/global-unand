<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    public function HitungKategori()
    {
        return DB::table('kategoris')->count();
    }

    public function TampilData()
    {
        return DB::table('kategoris')->get();
    }

    public function TampilDataHitungKategori()
    {
        return DB::table('kategoris')
        ->leftjoin('produks', 'kategoris.id', '=', 'produks.kategori_id')
        ->select('kategoris.nama_kategori', DB::raw('COUNT(produks.id) as jumlah_produk'))
        ->groupBy('kategoris.nama_kategori')
        ->orderBy('kategoris.id', 'asc')
        ->get();
    }

    public function TampilNamaKategori()
    {
        $kategoriPertama = DB::table('kategoris')
        ->orderBy('id', 'asc')
        ->first();

        return DB::table('kategoris')
        ->join('produks', 'kategoris.id', '=', 'produks.kategori_id')
        ->join('produk_images', function ($join) {
            $join->on('produks.id', '=', 'produk_images.produk_id')
                ->whereRaw('produk_images.id = (SELECT MIN(id) FROM produk_images WHERE produk_id = produks.id)');
        })
        ->where('kategoris.id', $kategoriPertama->id)
        ->get();
    }

    public function TampilNamaKategori1()
    {
        $kategoriPertama = DB::table('kategoris')
        ->orderBy('id', 'asc')
        ->first();

        return DB::table('kategoris')
        ->join('produks', 'kategoris.id', '=', 'produks.kategori_id')
        ->join('produk_images', function ($join) {
            $join->on('produks.id', '=', 'produk_images.produk_id')
                ->whereRaw('produk_images.id = (SELECT MIN(id) FROM produk_images WHERE produk_id = produks.id)');
        })
        ->where('kategoris.id', $kategoriPertama->id)->limit(1)
        ->get();
    }

    public function DetailDataKategori($nama_kategori)
    {

        return DB::table('kategoris')
            ->join('produks', 'kategoris.id', '=', 'produks.kategori_id')
            ->join('produk_images', function ($join) {
                $join->on('produks.id', '=', 'produk_images.produk_id')
                    ->whereRaw('produk_images.id = (SELECT MIN(id) FROM produk_images WHERE produk_id = produks.id)');
            })
            ->where('nama_kategori', $nama_kategori)
            ->orderBy('produks.id', 'desc')
            ->paginate(9);


        // return DB::table('kategoris')
        // ->join('produks', 'kategoris.id', '=', 'produks.kategori_id')
        // ->join('produk_images', function ($join) {
        //     $join->on('produks.id', '=', 'produk_images.produk_id')
        //         ->whereRaw('produk_images.id = (SELECT MIN(id) FROM produk_images WHERE produk_id = produks.id)');
        // })
        // ->where('nama_kategori', $nama_kategori)
        // ->orderBy('produks.id', 'desc')
        // ->paginate(9);
    }

    public function DetailDataNamaKategori($nama_kategori)
    {
        return DB::table('kategoris')->where('nama_kategori', $nama_kategori)->first();
    }

    public function DetailData($id)
    {
        return DB::table('kategoris')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('kategoris')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('kategoris')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('kategoris')->where('id', $id)->delete();
    }
}
