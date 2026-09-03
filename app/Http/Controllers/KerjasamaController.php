<?php

namespace App\Http\Controllers;

use App\Models\Kerjasama;
use Illuminate\Http\Request;

class KerjasamaController extends Controller
{
    private $Kerjasama;
    public function __construct()
    {
        $this->Kerjasama = new Kerjasama();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'kerjasama' => $this->Kerjasama->tampildata()
        ];
        return view('admin.kerjasama.kerjasama', $data);
    }

    public function show($id)
    {
        $data = [
            'kerjasama' => $this->Kerjasama->ShowData($id)
        ];
        return view('admin.kerjasama.show', $data);
    }

    public function tambah()
    {
        return view('admin.kerjasama.create');
    }
    public function insert()
    {
        Request()->validate([
            'judul' => 'required',
            'tanggal' => 'required',
            'konten' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:1024',
        ], [
            'judul.required' => 'Judul Kerjasama Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Kerjasama Wajib Diisi !!',
            'konten.required' => 'Isi Kerjasama Wajib Diisi !!',
            'thumbnail.required' => 'Thumbnail Wajib Diisi !!',
            'thumbnail.mimes' => 'Thumbnail Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = Request()->thumbnail;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);
        $data = [
            'judul' => Request()->judul,
            'konten' => Request()->konten,
            'tanggal' => Request()->tanggal,
            'thumbnail' => $fileName,
        ];

        $this->Kerjasama->AddData($data);
        return redirect()->route('kerjasama')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Kerjasama->ShowData($id)) {
            abort('404');
        }
        $data = [
            'kerjasama' => $this->Kerjasama->ShowData($id)
        ];
        return view('admin.kerjasama.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'judul' => 'required',
            'tanggal' => 'required',
            'konten' => 'required',
            'thumbnail' => 'mimes:jpg,jpeg,png|max:1024',
        ], [
            'judul.required' => 'Judul Kerjasama Wajib Diisi !!',
            'taggal.required' => 'Tanggal Kerjasama Wajib Diisi !!',
            'konten.required' => 'Isi Kerjasama Wajib Diisi !!',
            'thumbnail.mimes' => 'Thumbnail Dalam Format JPG, JPEG, PNG !!',
        ]);

        if (Request()->thumbnail <> "") {
            $file = Request()->thumbnail;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);

            $data = [
                'judul' => Request()->judul,
                'konten' => Request()->konten,
                'tanggal' => Request()->tanggal,
                'thumbnail' => $fileName,
            ];
            $this->Kerjasama->EditData($id, $data);
        } else {
            $data = [
                'judul' => Request()->judul,
                'konten' => Request()->konten,
                'tanggal' => Request()->tanggal,
            ];
            $this->Kerjasama->EditData($id, $data);
        }
        return redirect()->route('kerjasama')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $kerjasama = $this->Kerjasama->ShowData($id);
        if ($kerjasama->thumbnail <> "") {
            unlink(public_path('thumbnail') . '/' . $kerjasama->thumbnail);
        }

        $this->Kerjasama->DeleteData($id);
        return redirect()->route('kerjasama')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
