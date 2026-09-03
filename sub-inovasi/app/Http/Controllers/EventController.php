<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    private $Event;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Event = new Event();
    }
    public function index()
    {
        $data = [
            'events' => $this->Event->TampilData(),
        ];
        return view('Admin.Event.index', $data);
    }

    public function detail($slug)
    {
        $data = [
            'events' => $this->Event->ViewBerita($slug)
        ];
        return view('Admin.Event.detail', $data);
    }

    public function tambah()
    {
        return view('Admin.Event.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'title' => 'required',
            'konten' => 'required',
            'tgl' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:1024',
        ], [
            'title.required' => 'Judul Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'thumbnail.required' => 'Foto Wajib Diisi !!',
            'tgl.required' => 'Tgl Event Wajib Diisi !!',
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
            'tgl' => Request()->tgl,
            'slug' => Str::slug(Request()->title),
            'thumbnail' => $fileName,
            'video' => str_replace($gantiDari, $gantiKe, $input),
        ];

        $this->Event->TambahData($data);
        return redirect()->route('event')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'events' => $this->Event->DetailData($id),
        ];
        return view('Admin.Event.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'title' => 'required',
            'konten' => 'required',
            'tgl' => 'required',
            'thumbnail' => 'mimes:jpg,jpeg,png|max:1024',
        ], [
            'title.required' => 'Judul Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'tgl.required' => 'Tgl Event Wajib Diisi !!',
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
                'tgl' => Request()->tgl,
                'slug' => Str::slug(Request()->title),
                'thumbnail' => $fileName,
                'video' => str_replace($gantiDari, $gantiKe, $input),
            ];
            $this->Event->EditData($id, $data);

        }else{
            $data = [
                'title' => Request()->title,
                'konten' => Request()->konten,
                'tgl' => Request()->tgl,
                'slug' => Str::slug(Request()->title),
                'video' => str_replace($gantiDari, $gantiKe, $input),
            ];
            $this->Event->EditData($id, $data);
        }

        return redirect()->route('event')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $berita = $this->Event->DetailData($id);
        if ($berita->thumbnail <> "") {
            unlink(public_path('assets/foto') . '/' . $berita->thumbnail);
        }
        $this->Event->HapusData($id);
        return redirect()->route('event')->with('pesan', 'Data Berhasil Dihapus');
    }
}
