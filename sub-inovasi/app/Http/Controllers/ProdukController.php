<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    private $Produk;
    private $Kategori;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Produk = new Produk();
        $this->Kategori = new Kategori();
    }
    public function index()
    {
        $data = [
            'produks' => $this->Produk->TampilData(),
        ];
        return view('Admin.Produk.index', $data);
    }

    public function detail($slug)
    {
        $data = [
            'produkimages' => $this->Produk->TampilGambarProduk1($slug),
            'produkimages1' => $this->Produk->TampilGambarProduk($slug),
            'produks' => $this->Produk->ViewProduk($slug),
        ];
        return view('Admin.Produk.detail', $data);
    }

    public function tambah()
    {
        $data = [
            'kategoris' => $this->Kategori->TampilData(),
        ];
        return view('Admin.Produk.tambah', $data);
    }

    public function insert()
    {
        Request()->validate([
            'nama_produk' => 'required|unique:produks,nama_produk',
            'file_produk' => 'mimes:pdf,docx|max:5000',
            'kategori_id' => 'required',
            'konten_produk' => 'required',
        ], [
            'nama_produk.required' => 'Produk Wajib Diisi !!',
            'kategori_id.required' => 'Kategori Wajib Diisi !!',
            'konten_produk.required' => 'Konten Wajib Diisi !!',
            'nama_produk.unique' => 'Nama Produk Sudah Ada !!'
        ]);

        $input = Request()->video_produk;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantiKe = "https://www.youtube.com/embed/";

        if (Request()->file_produk <> "") {
            $file = Request()->file_produk;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'kategori_id' => Request()->kategori_id,
                'nama_produk' => Request()->nama_produk,
                'konten_produk' => Request()->konten_produk,
                'video_produk' => str_replace($gantiDari, $gantiKe, $input),
                'file_produk' => $fileName,
                'slug' => Str::slug(Request()->nama_produk),
                'user_id' => Auth::user()->id,
            ];
            $this->Produk->TambahData($data);

        } else {
            
        $data = [
            'kategori_id' => Request()->kategori_id,
            'nama_produk' => Request()->nama_produk,
            'konten_produk' => Request()->konten_produk,
            'video_produk' => str_replace($gantiDari, $gantiKe, $input),
            'slug' => Str::slug(Request()->nama_produk),
            'user_id' => Auth::user()->id,
        ];
        $this->Produk->TambahData($data);
        }

        return redirect()->route('produk')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'produks' => $this->Produk->DetailData($id),
            'kategoris' => $this->Kategori->TampilData(),
        ];
        return view('Admin.Produk.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'nama_produk' => 'required',
            'kategori_id' => 'required',
            'konten_produk' => 'required',
            'file_produk' => 'mimes:pdf,docx|max:5000',
        ], [
            'nama_produk.required' => 'Produk Wajib Diisi !!',
            'kategori_id.required' => 'Kategori Wajib Diisi !!',
            'konten_produk.required' => 'Konten Wajib Diisi !!',
        ]);

        $input = Request()->video_produk;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantiKe = "https://www.youtube.com/embed/";

        if (Request()->file_produk <> "") {
            $file = Request()->file_produk;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);
            $data = [
                'kategori_id' => Request()->kategori_id,
                'nama_produk' => Request()->nama_produk,
                'konten_produk' => Request()->konten_produk,
                'video_produk' => str_replace($gantiDari, $gantiKe, $input),
                'file_produk' => $fileName,
                'slug' => Str::slug(Request()->nama_produk),
                'user_id' => Auth::user()->id,
            ];
            $this->Produk->EditData($id, $data);

        } else {
            $data = [
                'kategori_id' => Request()->kategori_id,
                'nama_produk' => Request()->nama_produk,
                'konten_produk' => Request()->konten_produk,
                'video_produk' => str_replace($gantiDari, $gantiKe, $input),
                'slug' => Str::slug(Request()->nama_produk),
                'user_id' => Auth::user()->id,
            ];
            $this->Produk->EditData($id, $data);
        }

        return redirect()->route('produk')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $produk = $this->Produk->DetailData($id);
        if ($produk->file_produk <> "") {
            unlink(public_path('assets/foto') . '/' . $produk->file_produk);
        }
        $this->Produk->HapusData($id);
        return redirect()->route('produk')->with('pesan', 'Data Berhasil Dihapus');
    }
}
