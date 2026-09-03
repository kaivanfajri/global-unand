<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\News;
use App\Models\Layanan;
use App\Models\Program;
use App\Models\Visitor;
use App\Models\Kegiatan;
use App\Models\Kerjasama;
use App\Models\programs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->News = new News();
        $this->Kerjasama = new Kerjasama();
        $this->Layanan = new Layanan();
        $this->Kegiatan = new Kegiatan();
        $this->Program = new programs();
        $this->Visitor = new Visitor();
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data = [
            'hitungnews' => $this->News->HitungData(),
            'hitungkerjasama' => $this->Kerjasama->HitungData(),
            'hitunglayanan' => $this->Layanan->HitungData(),
            'hitungprogram' => $this->Program->HitungData(),
            'hitungkegiatan' => $this->Kegiatan->HitungData(),
            // 'hitungpengunjung' => $this->Visitor->diagram(),
            'visitorlogs' => $visitorlogs = Visitor::select(DB::raw('CONCAT(EXTRACT(YEAR FROM tanggal), "-", LPAD(EXTRACT(MONTH FROM tanggal), 2, "0"), "-01") AS bulan_tahun'), DB::raw('SUM(count) AS jumlah_view'))
                ->groupBy('bulan_tahun')
                ->orderBy('bulan_tahun')
                ->get(),
            'dates' => $visitorlogs->pluck('bulan_tahun'),
            'visitorviews' => $visitorlogs->pluck('jumlah_view'),

        ];
        return view('admin.dashboard.dashboard', $data);
    }
}
