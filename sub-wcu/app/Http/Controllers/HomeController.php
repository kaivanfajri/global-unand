<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\StatisticModel;
use Illuminate\Cache\RateLimiting\Limit;

class HomeController extends Controller
{

    public function index()
    {

        $tgl = NOW();
        $data['news'] = DB::table('tb_news')
            ->select(DB::Raw('SUM(view) as total_view'))
            // ->where('updated_at',$tgl)
            ->first();

        $data['pages'] = DB::table('tb_pages')
            ->select(DB::Raw('SUM(view) as total_pages'))
            // ->where('updated_at',$tgl)
            ->first();

        $data['rangkingtop'] = DB::table('tb_rangking')
            ->orderBy('rangking', 'ASC')
            ->first();

        $data['rangking'] = DB::table('tb_rangking')
            ->orderBy('rangking', 'DESC')
            ->first();

        $data['tahun'] = date('Y');

        return view('page.home', $data);
    }
    public function indexhome()
    {

        $ip_user = $_SERVER['REMOTE_ADDR'];

        $simpan = StatisticModel::insertOrIgnore([
            'ip' => $ip_user,
            'date' => NOW(),
            'created_at' => NOW()
        ]);


        $data['slider'] = DB::table('tb_slider')->get();
        $data['rangking'] = DB::table('tb_rangking')->get();
        $data['study'] = DB::table('tb_study')->get();
        $data['internasional'] = DB::table('tb_internasional')->get();
        $data['country'] = DB::table('tb_country')->get();
        $data['partners'] = DB::table('tb_partners')->limit(3)->get();
        $data['global'] = DB::table('tb_global')->get();


        $data['international_student'] = DB::table('map_international_students')
            ->get()
            ->map(function ($value) {
                return [$value->name, $value->code, (int) $value->pop];
            })
            ->sortByDesc(function ($value) {
                return $value[2];
            })
            ->take(5)
            ->values();


        $data['visiting_professor'] = DB::table('map_visiting_professors')
            ->get()
            ->map(function ($value) {
                return [$value->name, $value->code, (int) $value->pop];
            })
            ->sortByDesc(function ($value) {
                return $value[2];
            })
            ->take(5)
            ->values();



        $data['dosen'] = DB::table('tb_dosen')
            ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
            ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
            ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
            ->orderBy('tb_dosen.id', 'desc')
            ->limit(4)
            ->get();

        return view('landing_page.home', $data);
    }

    private function parseCSV($filepath)
    {
        $handle = fopen($filepath, 'r');
        $data = [];
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            $data[] = $row;
        }
        fclose($handle);
        return $data;
    }
}
