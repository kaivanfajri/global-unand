<?php

namespace App\Http\Controllers;

use App\Models\Keahlian;
use Illuminate\Http\Request;

class KeahlianController extends Controller
{
    private $Keahlian;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Keahlian = new Keahlian();
    }
    public function index()
    {
        $data = [
            'keahlians' => $this->Keahlian->TampilData(),
        ];
        return view('Admin.Keahlian.index', $data);
    }

    public function tambah()
    {
        return view('Admin.Keahlian.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'foto_keahlian' => 'required|mimes:jpg,jpeg,png,svg|max:1024',
            'nama_keahlian' => 'required|unique:keahlians,nama_keahlian',
            'number_keahlian' => 'required',
        ], [
            'foto_keahlian.required' => 'Foto Keahlian Wajib Diisi !!',
            'nama_keahlian.required' => 'Nama Keahlian Wajib Diisi !!',
            'nama_keahlian.unique' => 'Nama Keahlian Telah Ada !!',
            'number_keahlian.required' => 'Number Keahlian Wajib Diisi !!',
        ]);

        $file = Request()->foto_keahlian;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);

        $data = [
            'foto_keahlian' => $fileName,
            'nama_keahlian' => Request()->nama_keahlian,
            'number_keahlian' => Request()->number_keahlian,
        ];

        $this->Keahlian->TambahData($data);
        return redirect()->route('keahlian')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'keahlians' => $this->Keahlian->DetailData($id),
        ];
        return view('Admin.Keahlian.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'foto_keahlian' => 'mimes:jpg,jpeg,png,svg|max:1024',
            'nama_keahlian' => 'required',
            'number_keahlian' => 'required',
        ], [
            'nama_keahlian.required' => 'Nama Keahlian Wajib Diisi !!',
            'number_keahlian.required' => 'Number Keahlian Wajib Diisi !!',
        ]);

        if (Request()->foto_keahlian <> "") {
            $file = Request()->foto_keahlian;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'foto_keahlian' => $fileName,
                'nama_keahlian' => Request()->nama_keahlian,
                'number_keahlian' => Request()->number_keahlian,
            ];
            $this->Keahlian->EditData($id, $data);

        }else{
            $data = [
                'nama_keahlian' => Request()->nama_keahlian,
                'number_keahlian' => Request()->number_keahlian,
            ];
            $this->Keahlian->EditData($id, $data);
        }

        return redirect()->route('keahlian')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $keahlian = $this->Keahlian->DetailData($id);
        if ($keahlian->foto_keahlian <> "") {
            unlink(public_path('assets/foto') . '/' . $keahlian->foto_keahlian);
        }
        $this->Keahlian->HapusData($id);
        return redirect()->route('keahlian')->with('pesan', 'Data Berhasil Dihapus');
    }
}
