<?php

namespace App\Http\Controllers;

use App\Models\MasaDepan;
use Illuminate\Http\Request;

class MasaDepanController extends Controller
{
    private $MasaDepan;

    public function __construct()
    {
        $this->middleware('auth');
        $this->MasaDepan = new MasaDepan();
    }
    public function index()
    {
        $data = [
            'masadepans' => $this->MasaDepan->TampilData(),
        ];
        return view('Admin.MasaDepan.index', $data);
    }

    public function tambah()
    {
        return view('Admin.MasaDepan.tambah');
    }

    public function insert()
    {
        Request()->validate([

            'konten' => 'required',
            'image' => 'required|mimes:png,jpg,jpeg|max:4024'
        ], [

            'konten.required' => 'Konten Wajib Diisi !!',
            'image.required' => 'Foto Wajib Diisi !!',
        ]);

        $file = Request()->image;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('assets/foto'), $fileName);

        $data = [
            'title' => 'title',
            'konten' => Request()->konten,
            'image' => $fileName,
        ];

        $this->MasaDepan->TambahData($data);
        return redirect()->route('masadepan')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'masadepans' => $this->MasaDepan->DetailData($id),
        ];
        return view('Admin.MasaDepan.edit', $data);
    }

    public function update($id)
    {
        Request()->validate([

            'konten' => 'required',
            'image' => 'mimes:png,jpg,jpeg|max:4024'
        ], [
            'title.required' => 'Judul Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
        ]);

        if (Request()->image <> "") {
            $file = Request()->image;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [

                'konten' => Request()->konten,
                'image' => $fileName,
            ];
            $this->MasaDepan->EditData($id, $data);
        } else {
            $data = [
                'title' => 'title',
                'konten' => Request()->konten,
            ];

            $this->MasaDepan->EditData($id, $data);
        }

        return redirect()->route('masadepan')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $masadepan = $this->MasaDepan->DetailData($id);
        if ($masadepan->image <> "") {
            unlink(public_path('assets/foto') . '/' . $masadepan->image);
        }
        $this->MasaDepan->HapusData($id);
        return redirect()->route('masadepan')->with('pesan', 'Data Berhasil Dihapus');
    }
}
