<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Page;
use App\Models\About;
use App\Models\Visit;
use App\Models\Berita;
use App\Models\Client;
use App\Models\ClientContent;
use App\Models\Produk;
use App\Models\Setting;
use App\Models\Kategori;
use App\Models\Keahlian;
use App\Models\MasaDepan;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeUserController extends Controller
{
    private $Kategori;
    private $Setting;
    private $Produk;
    private $Client;
    private $Berita;
    private $About;
    private $Keahlian;
    private $MasaDepan;
    private $Menu;
    private $Page;
    private $Visit;
    private $Event;

    public function __construct()
    {
        $this->Kategori = new Kategori();
        $this->Setting = new Setting();
        $this->Produk = new Produk();
        $this->Client = new Client();
        $this->Berita = new Berita();
        $this->About = new About();
        $this->Keahlian = new Keahlian();
        $this->MasaDepan = new MasaDepan();
        $this->Menu = new Menu();
        $this->Page = new Page();
        $this->Visit = new Visit();
        $this->Event = new Event();
    }

    public function index()
    {
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=inovasi', [
            'verify' => false
        ]);
        $output = $response->getBody()->getContents();
        $beritapaginate = collect(json_decode($output)->data)->take(4);

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=inovasi&popular', [
            'verify' => false
        ]);
        $output = $response->getBody()->getContents();
        $beritaviews = collect(json_decode($output)->data)->take(6);

        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
            'produks' => $this->Produk->TampilDataImages(),
            'clients' => $this->Client->TampilData(),
            'beritas' => $this->Berita->TampilData4(),
            'beritass' => $this->Berita->TampilDataOffset(),
            'beritaviews' => $beritaviews,//$this->Berita->TampilDataView(),
            'beritapaginate' => $beritapaginate,//$this->Berita->TampilDataPaginate(),
            'keahlians' => $this->Keahlian->TampilData(),
            'masadepans' => $this->MasaDepan->TampilData(),
            'menus' => $this->Menu->TampilData(),
            'client_content' => ClientContent::first(),

        ];
        return view('User.Home.home', $data);
    }

    public function tentang()
    {
        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
            'abouts' => $this->About->TampilData(),
        ];
        return view('User.TentangKami.tentangkami', $data);
    }

    public function produk()
    {
        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'kategorinamas' => $this->Kategori->TampilNamaKategori(),
            'kategorinamas1' => $this->Kategori->TampilNamaKategori1(),
            'kategoriss' => $this->Kategori->TampilDataHitungKategori(),
            'settings' => $this->Setting->TampilData(),
            'produks' => $this->Produk->TampilDataBanyakDilihat(),
        ];

        // $item['produk'] = DB::table('produks')
        // ->select('produks.*', 'produks.id as id')
        // ->join('produk_images', 'produks.id', '=', 'produk_images.produk_id')
        // ->orderBy('produks.id', 'desc')
        // ->paginate(50);

        $item['produk'] = DB::table('produks')
        ->select('produks.*', 'produk_images.image', 'produks.id as id')
        ->join('produk_images', 'produks.id', '=', 'produk_images.produk_id')
        ->orderBy('produks.id', 'desc')
        ->paginate(9);


        // $item['dosen'] = DB::table('tb_dosen')
        // ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
        // ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
        // ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
        // ->orderBy('tb_dosen.id', 'desc')
        // ->paginate(9);

        return view('User.Produk.produk', $data, $item);
    }


    public function search(Request $request)
    {
        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'kategorinamas' => $this->Kategori->TampilNamaKategori(),
            'kategorinamas1' => $this->Kategori->TampilNamaKategori1(),
            'kategoriss' => $this->Kategori->TampilDataHitungKategori(),
            'settings' => $this->Setting->TampilData(),
            'produks' => $this->Produk->TampilDataBanyakDilihat(),
        ];

        // $item['produk'] = DB::table('produks')
        // ->select('produks.*', 'produk_images.image', 'produks.id as id')
        // ->join('produk_images', 'produks.id', '=', 'produk_images.produk_id')
        // ->orderBy('produks.id', 'desc')
        // ->paginate(9);

        $search = $request->input('search');

        $produk = DB::table('produks')
        ->select('produks.*', 'produk_images.image', 'produks.id as id')
        ->join('produk_images', 'produks.id', '=', 'produk_images.produk_id')
        ->where('nama_produk', 'LIKE', "%{$search}%")
        ->orderBy('produks.id', 'desc')
        ->distinct()
        ->paginate(9);



        return view('User.Produk.produk', $data, compact('produk'));
    }



    public function detailproduk($slug)
    {
        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
            'produkimages' => $this->Produk->TampilGambarProduk1($slug),
            'produkimages1' => $this->Produk->TampilGambarProduk($slug),
            'produks' => $this->Produk->ViewProduk($slug),
            'produkss' => $this->Produk->Tampil4Data(),
        ];
        return view('User.Produk.detailproduk', $data);
    }

    public function detailkategori($nama_kategori)
    {
        $data = [
            'settings' => $this->Setting->TampilData(),
            'kategoris' => $this->Kategori->TampilData(),
            'kategoriss' => $this->Kategori->TampilDataHitungKategori(),
            'detailkategoris' => $this->Kategori->DetailDataKategori($nama_kategori),
            'detailnamakategoris' => $this->Kategori->DetailDataNamaKategori($nama_kategori),
            'produks' => $this->Produk->TampilDataBanyakDilihat(),
        ];
        return view('User.KategoriProduk.kategoriproduk', $data);
    }

    public function berita()
    {
        $page = $_GET['page'] ?? 1;
        $per_page = 4;

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=inovasi', [
            'verify' => false
        ]);
        $output = collect(json_decode($response->getBody()->getContents())->data);
        $total_beritas = $output->count();
        $beritapaginate = $output->skip($per_page*($page-1))->take($per_page);

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=inovasi&popular', [
            'verify' => false
        ]);
        $output = $response->getBody()->getContents();
        $beritaviews = collect(json_decode($output)->data)->take(6);

        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'eventupcoming' => $this->Event->TampilDataUpcoming(),
            'settings' => $this->Setting->TampilData(),
            'beritas' => $this->Berita->TampilData4(),
            'beritass' => $this->Berita->TampilDataOffset(),
            'beritaviews' => $beritaviews, //$this->Berita->TampilDataView(),
            'beritapaginate' => $beritapaginate, //$this->Berita->TampilDataPaginate(),
            'total_beritas' => $total_beritas,
            'per_page' => $per_page
        ];
        return view('User.Berita.berita', $data);
    }

    public function detailberita($slug)
    {
        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
            'beritas' => $this->Berita->ViewBerita($slug),
            'beritaviews' => $this->Berita->TampilDataView(),
        ];
        return view('User.Berita.detailberita', $data);
    }

	public function event()
    {
        $data = [
            'events' => $this->Event->TampilData4(),
            'eventss' => $this->Event->TampilDataOffset(),
            'eventupcoming' => $this->Event->TampilDataUpcoming(),
            'beritaviews' => $this->Berita->TampilDataView(),
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
        ];
        return view('User.Event.event', $data);
    }

    public function detailevent($slug)
    {
        $data = [
            'events' => $this->Event->ViewBerita($slug),

            'beritaviews' => $this->Berita->TampilDataView(),
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
        ];
        return view('User.Event.detailevent', $data);
    }

    public function namaroute($nama_route)
    {
        $data['pages'] = DB::table('pages')
            ->leftjoin('menus', 'pages.menu_id', '=', 'menus.id')
            ->where('menus.url', 'LIKE', '%' . $nama_route)
            ->get();

        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
            'beritas' => $this->Berita->TampilData4(),
            'beritass' => $this->Berita->TampilDataOffset(),
            'beritaviews' => $this->Berita->TampilDataView(),
            'nama' => $nama_route,
        ];

        $data['tampilpages'] = DB::table('pages')
            ->select('*', 'pages.id as id', 'pages.title as title_page')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->join('menus', 'menus.id', '=', 'pages.menu_id')
            ->where('menus.title', $nama_route)
            ->limit(4)
            ->get();

        $data['tampilpages2'] = DB::table('pages')
            ->select('*', 'pages.id as id', 'pages.title as title_page')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->join('menus', 'menus.id', '=', 'pages.menu_id')
            ->where('menus.title', $nama_route)
            ->limit(4)
            ->skip(4)
            ->get();

        return view('User.Page.page', $data);
    }

    public function detailpage($nama_route)
    {

        $data = [
            'kategoris' => $this->Kategori->TampilData(),
            'settings' => $this->Setting->TampilData(),
            'beritas' => $this->Berita->TampilData4(),
            'beritass' => $this->Berita->TampilDataOffset(),
            'beritaviews' => $this->Berita->TampilDataView(),
            'pages' => $this->Page->DetailDataPage($nama_route),
        ];

        return view('User.Page.detailpage', $data);
    }

}
