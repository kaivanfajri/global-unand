<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Page;
use App\Models\Navbar;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    private $Page, $Navbar;
    public function __construct()
    {
        $this->Page = new Page();
        $this->Navbar = new Navbar();
        $this->News = new News();
        $this->Setting = new Setting();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'page' => $this->Page->TampilData(),
            'navbar' => $this->Navbar->TampilData()
        ];
        return view('admin.page.page', $data);
    }
    public function show($id)
    {
        $data = [
            'page' => $this->Page->ShowData($id)
        ];
        return view('admin.page.show', $data);
    }
    public function tambah()
    {
        $data = [
            'navbar' => $this->Navbar->TampilData()
        ];
        return view('admin.page.create', $data);
    }
    public function insert()
    {
        Request()->validate([
            'navbar_id' => 'required',
            'tanggal' => 'required',
            'judul' => 'required',
            'konten' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png,svg|max:3024',
        ], [
            'navbar_id.required' => 'Menu Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Wajib Diisi !!',
            'judul.required' => 'Judul Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'thumbnail.required' => 'Foto Wajib Diisi !!',
            'thumbnail.mimes' => 'Foto Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = Request()->thumbnail;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);

        $data = [
            'user_id' => Auth::user()->id,
            'navbar_id' => Request()->navbar_id,
            'tanggal' => Request()->tanggal,
            'judul' => Request()->judul,
            'konten' => Request()->konten,
            'thumbnail' => $fileName,
        ];
        $this->Page->AddData($data);
        return redirect()->route('page')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Page->ShowData($id)) {
            abort('404');
        }
        $data = [
            'navbar' => $this->Navbar->TampilData(),
            'page' => $this->Page->ShowData($id)
        ];
        return view('admin.page.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'navbar_id' => 'required',
            'tanggal' => 'required',
            'judul' => 'required',
            'konten' => 'required',
            'thumbnail' => 'mimes:jpg,jpeg,png|max:3024',
        ], [
            'navbar_id.required' => 'Menu Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Wajib Diisi !!',
            'judul.required' => 'Judul Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'thumbnail.mimes' => 'Foto Dalam Format JPG, JPEG, PNG !!',
        ]);

        if (Request()->thumbnail <> "") {
            $file = Request()->thumbnail;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);

            $data = [
                'user_id' => Auth::user()->id,
                'navbar_id' => Request()->navbar_id,
                'tanggal' => Request()->tanggal,
                'judul' => Request()->judul,
                'konten' => Request()->konten,
                'thumbnail' => $fileName,
            ];
            $this->Page->EditData($id, $data);
        } else {
            $data = [
                'user_id' => Auth::user()->id,
                'navbar_id' => Request()->navbar_id,
                'tanggal' => Request()->tanggal,
                'judul' => Request()->judul,
                'konten' => Request()->konten,
            ];
            $this->Page->EditData($id, $data);
        }
        return redirect()->route('page')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $page = $this->Page->ShowData($id);
        if ($page->thumbnail <> "") {
            unlink(public_path('thumbnail') . '/' . $page->thumbnail);
        }

        $this->Page->DeleteData($id);
        return redirect()->route('page')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
