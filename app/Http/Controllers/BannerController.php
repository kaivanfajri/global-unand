<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    private $Banner;
    public function __construct()
    {
        $this->Banner = new Banner();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'banner' => $this->Banner->tampildata()
        ];
        return view('admin.banner.banner', $data);
    }

    public function show($id)
    {
        $data = [
            'banner' => $this->Banner->ShowData($id)
        ];
        return view('admin.banner.show', $data);
    }

    public function tambah()
    {
        return view('admin.banner.create');
    }
    public function insert()
    {
        Request()->validate([
            // 'image' => 'required|mimes:jpg,jpeg,png|max:1024',
            // 'deskripsi' => 'required',
            'button_url' => 'required',
            'button_text' => 'required',
        ], [
            // 'image.required' => 'Image Wajib Diisi !!',
            // 'image.mimes' => 'Image Dalam Format JPG, JPEG, PNG !!',
            // 'deskripsi.required' => 'Deskripsi Wajib Diisi !!',
            'button_url.required' => 'Button URL Wajib Diisi !!',
            'button_text.required' => 'Button Text Wajib Diisi !!',
        ]);

        $file = Request()->image;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);

        $data = [
            'deskripsi' => Request()->deskripsi,
            'button_url' => Request()->button_url,
            'button_text' => Request()->button_text,
            'image' => $fileName,
        ];

        $this->Banner->AddData($data);
        return redirect()->route('banner')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Banner->ShowData($id)) {
            abort('404');
        }
        $data = [
            'banner' => $this->Banner->ShowData($id)
        ];
        return view('admin.banner.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'image' => 'mimes:jpg,jpeg,png|max:1024',
            'deskripsi' => 'required',
            'button_url' => 'required',
            'button_text' => 'required',
        ], [
            'image.mimes' => 'Image Dalam Format JPG, JPEG, PNG !!',
            'deskripsi.required' => 'Deskripsi Wajib Diisi !!',
            'button_url.required' => 'Button URL Wajib Diisi !!',
            'button_text.required' => 'Button Text Wajib Diisi !!',
        ]);

        if (Request()->image <> "") {
            $file = Request()->image;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);

            $data = [
                'image' => $fileName,
                'deskripsi' => Request()->deskripsi,
                'button_url' => Request()->button_url,
                'button_text' => Request()->button_text,
            ];
            $this->Banner->EditData($id, $data);
        } else {
            $data = [
                'deskripsi' => Request()->deskripsi,
                'button_url' => Request()->button_url,
                'button_text' => Request()->button_text,
            ];
            $this->Banner->EditData($id, $data);
        }
        return redirect()->route('banner')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $banner = $this->Banner->ShowData($id);
        if ($banner->image <> "") {
            unlink(public_path('thumbnail') . '/' . $banner->image);
        }

        $this->Banner->DeleteData($id);
        return redirect()->route('banner')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
