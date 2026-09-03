<?php

namespace App\Http\Controllers;

use App\Models\Struktur_organisasi;
use Illuminate\Http\Request;

class StrukturorganisasiController extends Controller
{
    private $Struktur_organisasi;
    public function __construct()
    {
        $this->Struktur_organisasi = new Struktur_organisasi();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'so' => $this->Struktur_organisasi->tampildata()
        ];
        return view('admin.strukturorganisasi.strukturorganisasi', $data);
    }
    public function tambah()
    {
        return view('admin.strukturorganisasi.create');
    }
    public function insert()
    {
        Request()->validate([
            // 'nama' => 'required',
            // 'jabatan' => 'required',
            'image' => 'required|mimes:jpg,jpeg,png|max:1024',

        ], [
            // 'nama.required' => 'Nama Wajib Diisi !!',
            // 'jabatan.required' => 'Jabatan Wajib Diisi !!',
            'image.required' => 'image Wajib Diisi !!',
            'image.mimes' => 'image Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = request()->image;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);

        $data = [
            // 'nama' => Request()->nama,
            // 'jabatan' => Request()->jabatan,
            'image' => $fileName

        ];

        $this->Struktur_organisasi->AddData($data);
        return redirect()->route('strukturorganisasi')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Struktur_organisasi->ShowData($id)) {
            abort('404');
        }
        $data = [
            'so' => $this->Struktur_organisasi->ShowData($id)
        ];
        return view('admin.strukturorganisasi.update', $data);
    }
    public function update( Request $r , $id)
    {

        // Ambil file gambar dari request
    $file = $r->file('image');
    $fileName = null;

    if ($file) {
        // Mendapatkan nama file asli
        $fileName = $file->getClientOriginalName();

        // Menyimpan file ke folder 'thumbnail'
        $file->move(public_path('thumbnail'), $fileName);
    }

    // Update record di database jika ada file
    if ($fileName) {
        $simpan = Struktur_organisasi::where('id', $id)->update([
            'image' => $fileName,
            'updated_at' => NOW()
        ]);

        if ($simpan) {
            return redirect()->route('strukturorganisasi')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    } else {
        // Jika tidak ada file, tidak lakukan update
        return redirect()->route('strukturorganisasi')->with('info', 'Tidak ada perubahan data.');
    }
    }
    public function hapus($id)
    {
        $this->Struktur_organisasi->DeleteData($id);
        return redirect()->route('strukturorganisasi')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
