<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    private $About;
    public function __construct()
    {
        $this->About = new About();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'about' => $this->About->tampildata()
        ];
        return view('admin.about.about', $data);
    }
    public function show($id)
    {
        $data = [
            'about' => $this->About->ShowData($id)
        ];
        return view('admin.about.show', $data);
    }
    public function tambah()
    {
        return view('admin.about.create');
    }
    public function insert()
    {
        Request()->validate([
            'title' => 'required',
            'konten' => 'required',
            'image' => 'required|mimes:jpg,jpeg,png|max:1024',
        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'konten.required' => 'Isi Wajib Diisi !!',
            'image.required' => 'image Wajib Diisi !!',
            'image.mimes' => 'image Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = Request()->image;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);
        $data = [
            'title' => Request()->title,
            'konten' => Request()->konten,
            'image' => $fileName,
        ];
        $this->About->AddData($data);
        return redirect()->route('about')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->About->ShowData($id)) {
            abort('404');
        }
        $data = [
            'about' => $this->About->ShowData($id)
        ];
        return view('admin.about.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'title' => 'required',
            'konten' => 'required',
            'image' => 'mimes:jpg,jpeg,png|max:1024',
        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'konten.required' => 'Isi Wajib Diisi !!',
            'image.mimes' => 'image Dalam Format JPG, JPEG, PNG !!',
        ]);

        if (Request()->image <> "") {
            $file = Request()->image;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);
            $data = [
                'title' => Request()->title,
                'konten' => Request()->konten,
                'image' => $fileName,
            ];
            $this->About->EditData($id, $data);
        } else {
            $data = [
                'title' => Request()->title,
                'konten' => Request()->konten,
            ];
            $this->About->EditData($id, $data);
        }
        return redirect()->route('about')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $about = $this->About->ShowData($id);
        if ($about->image <> "") {
            unlink(public_path('thumbnail') . '/' . $about->image);
        }

        $this->About->DeleteData($id);
        return redirect()->route('about')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
