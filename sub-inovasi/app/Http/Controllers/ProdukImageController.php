<?php

namespace App\Http\Controllers;

use App\Models\ProdukImage;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukImageController extends Controller
{
    private $ProdukImage;
    private $Produk;

    public function __construct()
    {
        $this->middleware('auth');
        $this->ProdukImage = new ProdukImage();
        $this->Produk = new Produk();

    }
    public function index()
    {
        $data = [
            'produkimages' => $this->ProdukImage->TampilData(),
        ];
        return view('Admin.Produk.ProdukImage.index', $data);
    }

    public function tambah()
    {
        $data = [
            'produks' => $this->Produk->TampilData(),
        ];
        return view('Admin.Produk.ProdukImage.tambah', $data);
    }

    public function insert()
    {
        Request()->validate([
            'produk_id' => 'required',
            'image' => 'required|mimes:jpg,jpeg,png|max:1024',
        ], [
            'produk_id.required' => 'Produk Wajib Diisi !!',
            'image.required' => 'Image Wajib Diisi !!',
        ]);

        $file = Request()->image;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);

        $data = [
            'produk_id' => Request()->produk_id,
            'image' => $fileName,
        ];

        $this->ProdukImage->TambahData($data);
        return redirect()->route('produkimage')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'produkimages' => $this->ProdukImage->DetailData($id),
            'produks' => $this->Produk->TampilData(),
        ];
        return view('Admin.Produk.ProdukImage.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'produk_id' => 'required',
        ], [
            'produk_id.required' => 'Produk Wajib Diisi !!',
        ]);

        if (Request()->image <> "") {
            $file = Request()->image;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'produk_id' => Request()->produk_id,
                'image' => $fileName,
            ];

            $this->ProdukImage->EditData($id, $data);
        }else {
            $data = [
                'produk_id' => Request()->produk_id
            ];

            $this->ProdukImage->EditData($id, $data);
        }

        return redirect()->route('produkimage')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $ProdukImage = $this->ProdukImage->DetailData($id);
        if ($ProdukImage->image <> "") {
            unlink(public_path('assets/foto') . '/' . $ProdukImage->image);
        }
        $this->ProdukImage->HapusData($id);
        return redirect()->route('produkimage')->with('pesan', 'Data Berhasil Dihapus');
    }
}
