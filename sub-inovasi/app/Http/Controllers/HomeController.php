<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Berita;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    private $Kategori;
    private $Produk;
    private $Berita;
    private $Visit;
    private $User;
    public function __construct()
    {
        $this->middleware('auth');
        $this->Kategori = new Kategori();
        $this->Produk = new Produk();
        $this->Berita = new Berita();
        $this->User = new User();
        $this->Visit = new Visit();
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = User::count();

        $data = [
            'kategoris' => $this->Kategori->HitungKategori(),
            'produks' => $this->Produk->HitungProduk(),
            'beritas' => $this->Berita->HitungBerita(),
            'visitorlogs' => $visitorlogs = Visit::select(DB::raw('CONCAT(EXTRACT(YEAR FROM tglview), "-", LPAD(EXTRACT(MONTH FROM tglview), 2, "0"), "-01") AS bulan_tahun'), DB::raw('SUM(view) AS jumlah_view'))
            ->groupBy('bulan_tahun')
            ->orderBy('bulan_tahun')
            ->get(),
            'dates' => $visitorlogs->pluck('bulan_tahun'),
            'visitorviews' => $visitorlogs->pluck('jumlah_view'),
            'users' => $user,
        ];

        return view('Admin.Home.home', $data);
    }
}
