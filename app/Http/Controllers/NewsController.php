<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\News;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    private $News, $Kategori;
    public function __construct()
    {
        $this->News = new News();
        $this->Kategori = new Kategori();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'news' => $this->News->TampilData(),
        ];
        return view('admin.news.news', $data);
    }

    public function show($slug)
    {
        $data = [
            'news' => $this->News->ShowDataDilihat($slug)
        ];
        return view('admin.news.show', $data);
    }
    public function tambah()
    {
        $data = [
            'kategori' => DB::table('kategoris')->get()
        ];
        return view('admin.news.create', $data);
    }
    public function insert()
    {
        Request()->validate([
            'title' => 'required',
            'id_kategori' => 'required',
            'kontent' => 'required',
            'tanggal' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:3024',
        ], [
            'id_kategori.required' => 'Kategori Berita Wajib Diisi !!',
            'title.required' => 'Judul Berita Wajib Diisi !!',
            'kontent.required' => 'Isi Berita Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Berita Wajib Diisi !!',
            'thumbnail.required' => 'Foto Wajib Diisi !!',
            'thumbnail.mimes' => 'Foto Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = Request()->thumbnail;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);

        $input = request()->link;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantike = "https://www.youtube.com/embed/";

        $data = [
            'user_id' => Auth::user()->id,
            'id_kategori' => Request()->id_kategori,
            'title' => Request()->title,
            'kontent' => Request()->kontent,
            'tanggal' => Request()->tanggal,
            'thumbnail' => $fileName,
            'link' => str_replace($gantiDari, $gantike, $input),
            'slug' => Str::slug(request()->title),
            'tags' => json_encode(request()->tags)
        ];
        $this->News->AddData($data);
        return redirect()->route('news')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->News->ShowData($id)) {
            abort('404');
        }
        $data = [
            'news' => $this->News->ShowData($id),
            'kategori' => DB::table('kategoris')->get()
        ];
        return view('admin.news.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'title' => 'required',
            'id_kategori' => 'required',
            'kontent' => 'required',
            'tanggal' => 'required',
            'thumbnail' => 'mimes:jpg,jpeg,png|max:3024',
        ], [
            'id_kategori.required' => 'Kategori Berita Wajib Diisi !!',
            'title.required' => 'Judul Berita Wajib Diisi !!',
            'kontent.required' => 'Isi Berita Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Berita Wajib Diisi !!',
            'thumbnail.mimes' => 'Foto Dalam Format JPG, JPEG, PNG !!',
        ]);

        if (Request()->thumbnail <> "") {
            $file = Request()->thumbnail;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);

            $input = request()->link;
            $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
            $gantike = "https://www.youtube.com/embed/";


            $data = [
                'user_id' => Auth::user()->id,
                'id_kategori' => Request()->id_kategori,
                'title' => Request()->title,
                'kontent' => Request()->kontent,
                'tanggal' => Request()->tanggal,
                'thumbnail' => $fileName,
                'link' => str_replace($gantiDari, $gantike, $input),
                'slug' => Str::slug(request()->title),
                'tags' => json_encode(request()->tags)
            ];
            $this->News->EditData($id, $data);
        } else {

            $input = request()->link;
            $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
            $gantike = "https://www.youtube.com/embed/";


            $data = [
                'user_id' => Auth::user()->id,
                'id_kategori' => Request()->id_kategori,
                'title' => Request()->title,
                'kontent' => Request()->kontent,
                'tanggal' => Request()->tanggal,
                'link' => str_replace($gantiDari, $gantike, $input),
                'slug' => Str::slug(request()->title),
                'tags' => json_encode(request()->tags)
            ];
            $this->News->EditData($id, $data);
        }
        return redirect()->route('news')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function hapus($id)
    {
        $news = $this->News->ShowData($id);
        if ($news->thumbnail <> "") {
            unlink(public_path('thumbnail') . '/' . $news->thumbnail);
        }

        $this->News->DeleteData($id);
        return redirect()->route('news')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
