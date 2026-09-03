<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    private $Kategori;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Kategori = new Kategori();
    }
    public function index()
    {
        $data = [
            'kategoris' => $this->Kategori->TampilData(),
        ];
        return view('Admin.Kategori.index', $data);
    }

    public function tambah()
    {
        return view('Admin.Kategori.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori'
        ], [
            'nama_kategori.required' => 'Kategori Wajib Diisi !!',
            'nama_kategori.unique' => 'Nama Kategori Sudah Ada !!'
        ]);

        $data = [
            'nama_kategori' => Request()->nama_kategori
        ];

        $this->Kategori->TambahData($data);
        return redirect()->route('kategori')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'kategoris' => $this->Kategori->DetailData($id),
        ];
        return view('Admin.Kategori.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'nama_kategori' => 'required'
        ], [
            'nama_kategori.required' => 'Kategori Wajib Diisi !!',
        ]);

        $data = [
            'nama_kategori' => Request()->nama_kategori
        ];

        $this->Kategori->EditData($id, $data);
        return redirect()->route('kategori')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $this->Kategori->HapusData($id);
        return redirect()->route('kategori')->with('pesan', 'Data Berhasil Dihapus');
    }
}
