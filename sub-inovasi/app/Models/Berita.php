<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Berita extends Model
{
    public function HitungBerita()
    {
        return DB::table('beritas')->count();
    }

    public function TampilDataView()
    {
        return DB::table('beritas')->orderBy('view_berita', 'desc')->limit(6)->get();
    }

    public function TampilData4()
    {
        return DB::table('beritas')->orderBy('id', 'desc')->limit(4)->get();
    }

    public function TampilDataOffset()
    {
        return DB::table('beritas')->orderBy('id', 'desc')->limit(4)->offset(4)->get();
    }

    public function TampilData()
    {
        return DB::table('beritas')->orderBy('id', 'desc')->get();
    }

    public function TampilDataPaginate() {
        return DB::table('beritas')->orderBy('id', 'desc')->paginate(4);
    }

    public function ViewBerita($slug)
    {
        $view_berita = DB::table('beritas')
        ->where('slug', $slug)
        ->first()->view_berita;

        DB::table('beritas')->where('slug', $slug)->update(['view_berita' => ++$view_berita]);

        return DB::table('beritas')->where('slug', $slug)->first();
    }

    public function DetailData($id)
    {
        return DB::table('beritas')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('beritas')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('beritas')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('beritas')->where('id', $id)->delete();
    }
}
