<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    //
    public function visimisi()
    {
        $data = DB::table('tb_visi_misi')->first();
        return view('landing_page.profil.visimisi', compact('data'));
    }

    public function struktur()
    {
        $data = DB::table('tb_struktur')->first();
        return view('landing_page.profil.struktur', compact('data'));
    }

    public function pimpinan()
    {
        $dataPrio1 = DB::table('tb_pimpinan')->where('prioritas', 1)->get();
        $dataPrio2 = DB::table('tb_pimpinan')->where('prioritas', 2)->get();
        return view('landing_page.profil.pimpinan', compact('dataPrio1', 'dataPrio2'));
    }

    public function aboutus()
    {
        $data = DB::table('tb_tentangkami')->first();
        return view('landing_page.profil.aboutus', compact('data'));
    }
}
