<?php

namespace App\Models;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class News extends Model
{
    public function HitungData()
    {
        return DB::table('news')->count();
    }

    public function TampilData()
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'users.id', '=', 'news.user_id')
            ->join('kategoris', 'news.id_kategori', '=', 'kategoris.id')
            ->orderBy('news.id', 'desc')
            ->get();
    }

    public function TampilDataPaginate() {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'users.id', '=', 'news.user_id')
            ->join('kategoris', 'news.id_kategori', '=', 'kategoris.id')
            ->orderBy('news.id', 'desc')
            ->paginate(4);
    }

    public function TampilDataterbaru()
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'users.id', '=', 'news.user_id')
            ->orderBy('news.tanggal', 'desc')
            ->limit(1)
            ->get();
    }
    public function TampilDataSlide1()
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'users.id', '=', 'news.user_id')
            ->orderBy('news.id', 'desc')
            ->limit(4)
            ->get();
    }
    public function TampilDataSlide2()
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'users.id', '=', 'news.user_id')
            ->orderBy('news.id', 'desc')
            ->limit(4)
            ->skip(4)
            ->get();
    }
    public function TampilDatapopuler()
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'users.id', '=', 'news.user_id')
            ->orderBy('news.dilihat', 'desc')
            ->limit(5)
            ->get();
    }

    public function ShowDataDilihat($slug)
    {

        $dilihat = DB::table('news')
            ->where('slug', $slug)
            ->first()->dilihat ?? 0;

        DB::table('news')->where('slug', $slug)->update(['dilihat' => ++$dilihat]);

        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'news.user_id', '=', 'users.id')
            ->where('news.slug', $slug)
            ->first();
    }

    public function ShowData($id)
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'news.user_id', '=', 'users.id')
            ->where('news.id', $id)
            ->first();
    }

    public function ShowDataBerita($slug)
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('users', 'news.user_id', '=', 'users.id')
            ->where('news.slug', $slug)
            ->first();
    }

    public function AddData($data)
    {
        DB::table('news')->insert($data);
    }
    public function EditData($id, $data)
    {
        DB::table('news')->where('id', $id)->update($data);
    }
    public function DeleteData($id)
    {
        DB::table('news')->where('id', $id)->delete();
    }


    public function TampilDataKategori($nama_kategori)
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('kategoris', 'news.id_kategori', '=', 'kategoris.id')
            ->where('kategoris.nama_kategori', $nama_kategori)
            ->limit(4)
            ->get();
    }
    public function TampilDataKategori2($nama_kategori)
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('kategoris', 'news.id_kategori', '=', 'kategoris.id')
            ->where('kategoris.nama_kategori', $nama_kategori)
            ->limit(4)
            ->skip(4)
            ->get();
    }
    public function TampilDataKategoriPaginate($nama_kategori) {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('kategoris', 'news.id_kategori', '=', 'kategoris.id')
            ->where('kategoris.nama_kategori', $nama_kategori)
            ->orderBy('news.id', 'desc')
            ->paginate(4);
    }

    public function TampilDataKategoriPopuler($nama_kategori)
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('kategoris', 'news.id_kategori', '=', 'kategoris.id')
            ->where('kategoris.nama_kategori', $nama_kategori)
            ->limit(7)
            ->orderBy('news.dilihat', 'desc')
            ->get();
    }
    public function TampilNamaKategori1($nama_kategori)
    {
        return DB::table('news')
            ->select('*', 'news.id as id')
            ->join('kategoris', 'news.id_kategori', '=', 'kategoris.id')
            ->where('kategoris.nama_kategori', $nama_kategori)->Limit(1)
            ->first();
    }
}
