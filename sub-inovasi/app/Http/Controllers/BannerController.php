<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    private $Banner;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Banner = new Banner();
    }
    public function index()
    {
        $data = [
            'banners' => $this->Banner->TampilData(),
        ];
        return view('Admin.Banner.index', $data);
    }

    public function tambah()
    {
        return view('Admin.Banner.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'image' => 'required|mimes:jpg,jpeg,png|max:1024',
            'deskripsi' => 'required',
            'button_url' => 'required',
            'button_text' => 'required',
        ], [
            'image.required' => 'Image Wajib Diisi !!',
            'deskripsi.required' => 'Deskripsi Wajib Diisi !!',
            'button_url.required' => 'Button Url Wajib Diisi !!',
            'button_text.required' => 'Button Text Wajib Diisi !!',
        ]);

        $file = Request()->image;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);

        $data = [
            'image' => $fileName,
            'deskripsi' => Request()->deskripsi,
            'button_url' => Request()->button_url,
            'button_text' => Request()->button_text,
        ];

        $this->Banner->TambahData($data);
        return redirect()->route('banner')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'banners' => $this->Banner->DetailData($id),
        ];
        return view('Admin.Banner.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'image' => 'mimes:jpg,jpeg,png|max:1024',
            'deskripsi' => 'required',
            'button_url' => 'required',
            'button_text' => 'required',
        ], [
            'deskripsi.required' => 'Deskripsi Wajib Diisi !!',
            'button_url.required' => 'Button Url Wajib Diisi !!',
            'button_text.required' => 'Button Text Wajib Diisi !!',
        ]);

        if (Request()->image <> "") {
            $file = Request()->image;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'image' => $fileName,
                'deskripsi' => Request()->deskripsi,
                'button_url' => Request()->button_url,
                'button_text' => Request()->button_text,
            ];
            $this->Banner->EditData($id, $data);

        }else{
            $data = [
                'deskripsi' => Request()->deskripsi,
                'button_url' => Request()->button_url,
                'button_text' => Request()->button_text,
            ];
            $this->Banner->EditData($id, $data);
        }

        return redirect()->route('banner')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $banner = $this->Banner->DetailData($id);
        if ($banner->image <> "") {
            unlink(public_path('assets/foto') . '/' . $banner->image);
        }
        $this->Banner->HapusData($id);
        return redirect()->route('banner')->with('pesan', 'Data Berhasil Dihapus');
    }
}
