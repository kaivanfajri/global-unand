<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    private $Layanan;
    public function __construct()
    {
        $this->Layanan = new Layanan();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'layanan' => $this->Layanan->tampildata()
        ];
        return view('admin.layanan.layanan', $data);
    }

    public function show($id)
    {
        $data = [
            'layanan' => $this->Layanan->ShowData($id)
        ];
        return view('admin.layanan.show', $data);
    }

    public function tambah()
    {
        return view('admin.layanan.create');
    }
    public function insert()
    {
        Request()->validate([
            'judul' => 'required',
            'tanggal' => 'required',
            'konten' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:2024',
        ], [
            'judul.required' => 'Judul Layanan Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Layanan Wajib Diisi !!',
            'konten.required' => 'Isi layanan Wajib Diisi !!',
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

        $this->Layanan->AddData($data);
        return redirect()->route('layanan')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Layanan->ShowData($id)) {
            abort('404');
        }
        $data = [
            'layanan' => $this->Layanan->ShowData($id)
        ];
        return view('admin.layanan.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'judul' => 'required',
            'tanggal' => 'required',
            'konten' => 'required',
            'thumbnail' => 'mimes:jpg,jpeg,png|max:2024',
        ], [
            'judul.required' => 'Judul layanan Wajib Diisi !!',
            'taggal.required' => 'Tanggal layanan Wajib Diisi !!',
            'konten.required' => 'Isi layanan Wajib Diisi !!',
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
            $this->Layanan->EditData($id, $data);
        } else {
            $data = [
                'judul' => Request()->judul,
                'konten' => Request()->konten,
                'tanggal' => Request()->tanggal,
            ];
            $this->Layanan->EditData($id, $data);
        }
        return redirect()->route('layanan')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $layanan = $this->Layanan->ShowData($id);
        if ($layanan->thumbnail <> "") {
            unlink(public_path('thumbnail') . '/' . $layanan->thumbnail);
        }

        $this->Layanan->DeleteData($id);
        return redirect()->route('layanan')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
