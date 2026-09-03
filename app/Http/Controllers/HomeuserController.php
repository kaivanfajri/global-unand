<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Page;
use App\Models\About;
use App\Models\Banner;
use App\Models\Navbar;
use App\Models\Layanan;
use App\Models\programs;
use App\Models\Setting;
use App\Models\Visitor;
use App\Models\Download;
use App\Models\downloadModel;
use App\Models\Kategori;
use App\Models\Kegiatan;
use App\Models\Visimisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Struktur_organisasi;

class HomeuserController extends Controller
{
    private $Setting, $News, $About, $Visimisi, $Visitor, $Navbar, $Download, $Struktur_organisasi, $Layanan, $Page, $Program, $Kegiatan, $Kategori;
    public function __construct()
    {
        $this->Setting = new Setting();
        $this->News = new News();
        $this->About = new About();
        $this->Visimisi = new Visimisi();
        $this->Struktur_organisasi = new Struktur_organisasi();
        $this->Layanan = new Layanan();
        $this->Program = new programs();
        $this->Kegiatan = new Kegiatan();
        $this->Kategori = new Kategori();
        $this->Page = new Page();
        $this->Download = new Download();
        $this->Visitor = new Visitor();
        $this->Navbar = new Navbar();
    }

    public function index()
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'setting' => $this->Setting->tampildata(),
            'newsterbaru' => $this->News->TampilDataterbaru(),
            'news1' => $this->News->TampilDataSlide1(),
            'news2' => $this->News->TampilDataSlide2(),
            'newspaginate' => $this->News->TampilDataPaginate(),
            'newspopuler' => $this->News->TampilDatapopuler(),
            'page' => $this->Page->TampilDatauser(),
            'hitungpengunjung' => $this->Visitor->hitungpengunjung(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),
            'content' => DB::table('home_content')->orderBy('id', 'Desc')->first()
        ];

        return view('user.home.home', $data);
    }

    public function profil()
    {
        $data = [
            'programs' => $this->Program->tampildata(),
            'kategori' => $this->Kategori->tampildata(),
            'setting' => $this->Setting->tampildata(),
            'about' => $this->About->tampildata(),
            'navbar' => $this->Navbar->tampildata(),

        ];
        return view('user.profil.profil', $data);
    }
    public function visimisi()
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'setting' => $this->Setting->tampildata(),
            'visimisi' => $this->Visimisi->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),


        ];
        return view('user.visimisi.visimisi', $data);
    }
    public function strukturorganisasi()
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'setting' => $this->Setting->tampildata(),
            'strukturorganisasi' => $this->Struktur_organisasi->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),


        ];
        return view('user.strukturorganisasi.strukturorganisasi', $data);
    }
    public function detailberita($slug)
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'news' => $this->News->ShowDataDilihat($slug),
            'news1' => $this->News->TampilDataSlide1(),
            'setting' => $this->Setting->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),

        ];
        return view('user.home.detail', $data);
    }
    public function layanan()
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'layanan1' => $this->Layanan->TampilDataSlide1(),
            'layanan2' => $this->Layanan->TampilDataSlide2(),
            'layananpopuler' => $this->Layanan->TampilDatapopuler(),
            'setting' => $this->Setting->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),

        ];
        return view('user.layanan.layanan', $data);
    }
    public function detaillayanan($id)
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'setting' => $this->Setting->tampildata(),
            'layanan' => $this->Layanan->ShowData($id),
            'layanan1' => $this->Layanan->TampilDataSlide1(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),

        ];
        return view('user.layanan.detail', $data);
    }

    public function programs($title)
    {
        $data = [
            'programs' => $this->Program->tampildata(),
            'kategori' => $this->Kategori->tampildata(),
            'program' => $this->Program->ShowData($title),
            'setting' => $this->Setting->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
        ];

        return view('user.program.program', $data);
    }


    public function kegiatan()
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'kegiatanupcoming' => $this->Kegiatan->TampilDataUpcoming(),
            'kegiatan1' => $this->Kegiatan->TampilDataSlide1(),
            'kegiatan2' => $this->Kegiatan->TampilDataSlide2(),
            'kegiatanpopuler' => $this->Kegiatan->TampilDatapopuler(),
            'setting' => $this->Setting->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),


        ];
        return view('user.kegiatan.kegiatan', $data);
    }
    public function detailkegiatan($id)
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'setting' => $this->Setting->tampildata(),
            'kegiatan' => $this->Kegiatan->ShowData($id),
            'kegiatan1' => $this->Kegiatan->TampilDataSlide1(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),

        ];
        return view('user.kegiatan.detail', $data);
    }
    public function berita($nama_kategori)
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'beritakategoris' => $this->News->TampilDataKategori($nama_kategori),
            'beritakategoris2' => $this->News->TampilDataKategori2($nama_kategori),
            'beritanamakategoris' => $this->News->TampilNamaKategori1($nama_kategori),
            'beritapaginate' => $this->News->TampilDataPaginate(),
            'beritakategoripaginate' => $this->News->TampilDataKategoriPaginate($nama_kategori),
            'newspopuler' => $this->News->TampilDatapopuler(),
            'newspopuler1' => $this->News->TampilDataKategoriPopuler($nama_kategori),
            'setting' => $this->Setting->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),

        ];
        return view('user.berita.berita', $data);
    }
    public function download()
    {
        $data = [
            'kategori' => $this->Kategori->tampildata(),
            'setting' => $this->Setting->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'programs' => $this->Program->tampildata(),
            'download' => DB::table('tb_download')->get(),
        ];
        return view('user.download.download', $data);
    }

    public function downloaddoc($filename)
    {
        $filePath = public_path('dokumen/' . $filename);
        if (file_exists($filePath)) {
            $mimeType = mime_content_type($filePath);
            $headers = [
                'Content-Type' => $mimeType,
            ];
            return response()->file($filePath, $headers);
        } else {
            abort(404);
        }
    }
    public function namaroute($nama_route)
    {
        $data['pages'] = DB::table('pages')
            ->leftjoin('navbars', 'pages.navbar_id', '=', 'navbars.id')
            ->where('navbars.url', 'LIKE', '%' . $nama_route)
            ->get();
        $data = [
            'newspopuler' => $this->News->TampilDatapopuler(),
            'setting' => $this->Setting->tampildata(),
            'navbar' => $this->Navbar->tampildata(),
            'kategori' => $this->Kategori->tampildata(),
            'nama' => $nama_route,
            'programs' => $this->Program->tampildata(),

        ];
        $data['tampilpages'] = DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->join('navbars', 'navbars.id', '=', 'pages.navbar_id')
            ->where('navbars.url', "/" . $nama_route)
            ->limit(4)
            ->get();

        $data['tampilpages2'] = DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->join('navbars', 'navbars.id', '=', 'pages.navbar_id')
            ->where('navbars.url', "/" . $nama_route)
            ->limit(4)
            ->skip(4)
            ->get();

        return view('user.landing_page.pages', $data);
    }
    public function detailpage($nama_route)
    {

        $data['tampilpages'] = DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->join('navbars', 'navbars.id', '=', 'pages.navbar_id')
            ->where('navbars.title', $nama_route)
            ->limit(4)
            ->get();

        $data = [
            'setting' => $this->Setting->tampildata(),
            'kategori' => $this->Kategori->tampildata(),
            'page' => $this->Page->ShowData1($nama_route),
            'newspopuler' => $this->News->TampilDataSlide1(),
            'nama' => $nama_route,
            'programs' => $this->Program->tampildata(),



        ];
        return view('user.landing_page.detail', $data);
    }
}
