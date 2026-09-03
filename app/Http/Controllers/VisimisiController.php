<?php

namespace App\Http\Controllers;

use App\Models\Visimisi;
use Illuminate\Http\Request;

class VisimisiController extends Controller
{
    private $Visimisi;
    public function __construct()
    {
        $this->middleware('auth');
        $this->Visimisi = new Visimisi();
    }
    public function index()
    {
        $data = [
            'visimisi' => $this->Visimisi->tampildata()
        ];
        return view('admin.visimisi.visimisi', $data);
    }
    public function show($id)
    {
        $data = [
            'visimisi' => $this->Visimisi->ShowData($id)
        ];
        return view('admin.visimisi.show', $data);
    }
    public function tambah()
    {
        return view('admin.visimisi.create');
    }
    public function insert()
    {
        Request()->validate([
            'image_visi' => 'required|mimes:jpg,jpeg,png|max:1024',
            'konten_visi' => 'required',
            'image_misi' => 'required|mimes:jpg,jpeg,png|max:1024',
            'konten_misi' => 'required',
        ], [
            'konten_visi.required' => 'Konten Wajib Diisi !!',
            'image_visi.required' => 'Image Wajib Diisi !!',
            'image_visi.mimes' => 'Image Dalam Format JPG, JPEG, PNG !!',
            'konten_misi.required' => 'Konten Wajib Diisi !!',
            'image_misi.required' => 'Image Wajib Diisi !!',
            'image_misi.mimes' => 'Image Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = Request()->image_visi;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);

        $file1 = Request()->image_misi;
        $fileName1 = (time() - 1) . '.' . $file1->extension();
        $file1->move(public_path('thumbnail'), $fileName1);
        $data = [
            'konten_visi' => Request()->konten_visi,
            'image_visi' => $fileName,
            'konten_misi' => Request()->konten_misi,
            'image_misi' => $fileName1,
        ];
        $this->Visimisi->AddData($data);
        return redirect()->route('visimisi')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Visimisi->ShowData($id)) {
            abort('404');
        }
        $data = [
            'visimisi' => $this->Visimisi->ShowData($id)
        ];
        return view('admin.visimisi.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'image_visi' => 'mimes:jpg,jpeg,png|max:1024',
            'konten_visi' => 'required',
            'image_misi' => 'mimes:jpg,jpeg,png|max:1024',
            'konten_misi' => 'required',
        ], [
            'konten_visi.required' => 'Konten Wajib Diisi !!',
            'image_visi.mimes' => 'Image Dalam Format JPG, JPEG, PNG !!',
            'konten_misi.required' => 'Konten Wajib Diisi !!',
            'image_misi.mimes' => 'Image Dalam Format JPG, JPEG, PNG !!',
        ]);
        if (!empty(Request()->image_visi) && !empty(Request()->image_misi)) {
            $file = Request()->image_visi;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);

            $file1 = Request()->image_misi;
            $fileName1 = (time() - 1) . '.' . $file1->extension();
            $file1->move(public_path('thumbnail'), $fileName1);

            $data = [
                'konten_visi' => Request()->konten_visi,
                'image_visi' => $fileName,
                'image_misi' => $fileName1,
                'konten_misi' => Request()->konten_misi,
            ];
            $this->Visimisi->EditData($id, $data);
        } elseif (!empty(Request()->image_visi)) {
            $file = Request()->image_visi;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);

            $data = [
                'konten_visi' => Request()->konten_visi,
                'image_visi' => $fileName,
                'konten_misi' => Request()->konten_misi,
            ];
            $this->Visimisi->EditData($id, $data);
        } elseif (!empty(Request()->image_misi)) {
            $file = Request()->image_misi;
            $fileName1 = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName1);

            $data = [
                'konten_visi' => Request()->konten_visi,
                'image_misi' => $fileName1,
                'konten_misi' => Request()->konten_misi,
            ];
            $this->Visimisi->EditData($id, $data);
        } else {
            $data = [
                'konten_visi' => Request()->konten_visi,
                'konten_misi' => Request()->konten_misi,
            ];
            $this->Visimisi->EditData($id, $data);
        }
        return redirect()->route('visimisi')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $visimisi = $this->Visimisi->ShowData($id);
        if (!empty(Request()->image_visi) && !empty(Request()->image_misi)) {
            unlink(public_path('thumbnail') . '/' . $visimisi->image_visi);
            unlink(public_path('thumbnail') . '/' . $visimisi->image_misi);
        }

        $this->Visimisi->DeleteData($id);
        return redirect()->route('visimisi')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
