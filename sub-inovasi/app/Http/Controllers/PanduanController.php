<?php

namespace App\Http\Controllers;

use App\Models\Panduan;
use Illuminate\Http\Request;

class PanduanController extends Controller
{
    private $Panduan;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Panduan = new Panduan();
    }
    public function index()
    {
        $data = [
            'panduans' => $this->Panduan->TampilData(),
        ];
        return view('Admin.Panduan.index', $data);
    }

    public function tambah()
    {
        return view('Admin.Panduan.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'file_panduan' => 'required|mimes:pdf|max:5000',
            'nama_panduan' => 'required',
        ], [
            'file_panduan.required' => 'File Panduan Wajib Diisi !!',
            'nama_panduan.required' => 'Nama Panduan Wajib Diisi !!',
        ]);

        $file = Request()->file_panduan;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);

        $data = [
            'file_panduan' => $fileName,
            'nama_panduan' => Request()->nama_panduan,
        ];

        $this->Panduan->TambahData($data);
        return redirect()->route('panduan')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'panduans' => $this->Panduan->DetailData($id),
        ];
        return view('Admin.Panduan.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'file_panduan' => 'mimes:pdf|max:5000',
            'nama_panduan' => 'required',
        ], [
            'nama_panduan.required' => 'Nama Panduan Wajib Diisi !!',
        ]);

        if (Request()->file_panduan <> "") {
            $file = Request()->file_panduan;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'file_panduan' => $fileName,
                'nama_panduan' => Request()->nama_panduan,
            ];
            $this->Panduan->EditData($id, $data);

        }else{
            $data = [
                'nama_panduan' => Request()->nama_panduan,
            ];
            $this->Panduan->EditData($id, $data);
        }

        return redirect()->route('panduan')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $panduan = $this->Panduan->DetailData($id);
        if ($panduan->file_panduan <> "") {
            unlink(public_path('assets/foto') . '/' . $panduan->file_panduan);
        }
        $this->Panduan->HapusData($id);
        return redirect()->route('panduan')->with('pesan', 'Data Berhasil Dihapus');
    }
}