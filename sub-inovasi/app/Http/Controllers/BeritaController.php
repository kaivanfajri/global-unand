<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    private $Berita;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Berita = new Berita();
    }
    public function index()
    {
        $data = [
            'beritas' => $this->Berita->TampilData(),
        ];
        return view('Admin.Berita.index', $data);
    }

    public function detail($slug)
    {
        $data = [
            'beritas' => $this->Berita->ViewBerita($slug)
        ];
        return view('Admin.Berita.detail', $data);
    }

    public function tambah()
    {
        return view('Admin.Berita.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'title' => 'required',
            'konten' => 'required',
            'tglberita' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:1024',
        ], [
            'title.required' => 'Judul Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'thumbnail.required' => 'Foto Wajib Diisi !!',
            'tglberita.required' => 'Tgl Berita Wajib Diisi !!',
        ]);

        $file = Request()->thumbnail;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);
    
    	$input = Request()->video;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantiKe = "https://www.youtube.com/embed/";

        $data = [
            'title' => Request()->title,
            'konten' => Request()->konten,
            'tglberita' => Request()->tglberita,
            'slug' => Str::slug(Request()->title),
            'user_id' => Auth::user()->id,
            'thumbnail' => $fileName,
        	'video' => str_replace($gantiDari, $gantiKe, $input),
        ];

        $this->Berita->TambahData($data);
        return redirect()->route('berita')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'beritas' => $this->Berita->DetailData($id),
        ];
        return view('Admin.Berita.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'title' => 'required',
            'konten' => 'required',
            'tglberita' => 'required',
            'thumbnail' => 'mimes:jpg,jpeg,png|max:1024',
        ], [
            'title.required' => 'Judul Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'tglberita.required' => 'Tgl Berita Wajib Diisi !!',
        ]);
    
    	$input = Request()->video;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantiKe = "https://www.youtube.com/embed/";

        if (Request()->thumbnail <> "") {
            $file = Request()->thumbnail;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'title' => Request()->title,
                'konten' => Request()->konten,
                'tglberita' => Request()->tglberita,
                'slug' => Str::slug(Request()->title),
                'user_id' => Auth::user()->id,
                'thumbnail' => $fileName,
            	'video' => str_replace($gantiDari, $gantiKe, $input),
            ];
            $this->Berita->EditData($id, $data);

        }else{
            $data = [
                'title' => Request()->title,
                'konten' => Request()->konten,
                'tglberita' => Request()->tglberita,
                'slug' => Str::slug(Request()->title),
                'user_id' => Auth::user()->id,
            	'video' => str_replace($gantiDari, $gantiKe, $input),
            ];
            $this->Berita->EditData($id, $data);
        }

        return redirect()->route('berita')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $berita = $this->Berita->DetailData($id);
        if ($berita->thumbnail <> "") {
            unlink(public_path('assets/foto') . '/' . $berita->thumbnail);
        }
        $this->Berita->HapusData($id);
        return redirect()->route('berita')->with('pesan', 'Data Berhasil Dihapus');
    }
}
