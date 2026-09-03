<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    private $Kategori;
    public function __construct()
    {
        $this->Kategori = new Kategori();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'kategori' => $this->Kategori->tampildata()
        ];
        return view('admin.kategori.kategori', $data);
    }
    public function show($id)
    {
        $data = [
            'kategori' => $this->Kategori->ShowData($id)
        ];
        return view('admin.kategori.show', $data);
    }
    public function tambah()
    {
        return view('admin.kategori.create');
    }
    public function insert()
    {
        Request()->validate([
            'nama_kategori' => 'required',
        ], [
            'nama_kategori.required' => 'Kategori Wajib Diisi !!',
        ]);
        $data = [
            'nama_kategori' => Request()->nama_kategori,
        ];
        $this->Kategori->AddData($data);
        return redirect()->route('kategori')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Kategori->ShowData($id)) {
            abort('404');
        }
        $data = [
            'kategori' => $this->Kategori->ShowData($id)
        ];
        return view('admin.kategori.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'nama_kategori' => 'required',
        ], [
            'nama_kategori.required' => 'Kategori Wajib Diisi !!',
        ]);
        $data = [
            'nama_kategori' => Request()->nama_kategori,
        ];
        $this->Kategori->EditData($id, $data);
        return redirect()->route('kategori')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $this->Kategori->DeleteData($id);
        return redirect()->route('kategori')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
