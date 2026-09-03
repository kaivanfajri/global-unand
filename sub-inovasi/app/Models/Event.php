<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    public function TampilDataUpcoming()
    {
        $today = Carbon::now()->format('Y-m-d');

        return DB::table('events')
            ->where('tgl', '>', $today)
            ->orderBy('tgl', 'asc')
            ->limit(1)
            ->get();
    }
    public function TampilData4()
    {
        return DB::table('events')->orderBy('id', 'desc')->limit(4)->get();
    }

    public function TampilDataOffset()
    {
        return DB::table('events')->orderBy('id', 'desc')->limit(4)->offset(4)->get();
    }
    public function TampilDataView()
    {
        return DB::table('events')->orderBy('view_berita', 'desc')->limit(6)->get();
    }
    public function TampilData()
    {
        return DB::table('events')->orderBy('id', 'desc')->get();
    }

    public function ViewBerita($slug)
    {
        $view_berita = DB::table('events')
        ->where('slug', $slug)
        ->first()->view_berita;

        DB::table('events')->where('slug', $slug)->update(['view_berita' => ++$view_berita]);

        return DB::table('events')->where('slug', $slug)->first();
    }

    public function DetailData($id)
    {
        return DB::table('events')->where('id', $id)->first();
    }

    public function TambahData($data)
    {
        DB::table('events')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('events')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('events')->where('id', $id)->delete();
    }
}
