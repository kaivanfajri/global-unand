<?php

namespace App\Http\Controllers;

use App\Models\Navbar;
use Illuminate\Http\Request;

class NavbarController extends Controller
{
    private $Navbar;
    public function __construct()
    {
        $this->Navbar = new Navbar();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'navbar' => $this->Navbar->tampildata()
        ];
        return view('admin.navbar.navbar', $data);
    }

    public function show($id)
    {
        $data = [
            'navbar' => $this->Navbar->ShowData($id)
        ];
        return view('admin.navbar.show', $data);
    }

    public function tambah()
    {
        $data = [
            'navbar' => $this->Navbar->tampildata(true)
        ];
        return view('admin.navbar.create', $data);
    }
    public function insert()
    {
        Request()->validate([
            'title' => 'required',
            'url' => 'required',
        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'url.required' => 'Url Wajib Diisi !!',
        ]);
        $data = [
            'parent_id' => Request()->parent_id == '' ? null : Request()->parent_id,
            'title' => Request()->title,
            'url' => Request()->url,
        ];

        $this->Navbar->AddData($data);
        return redirect()->route('navbar')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Navbar->ShowData($id)) {
            abort('404');
        }
        $data = [
            'navbar' => $this->Navbar->ShowData($id),
            'navbar1' => $this->Navbar->tampildata(true)
        ];
        return view('admin.navbar.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'title' => 'required',
            'url' => 'required',
        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'url.required' => 'Url Wajib Diisi !!',
        ]);

        $data = [
            'parent_id' => Request()->parent_id == '' ? null : Request()->parent_id,
            'title' => Request()->title,
            'url' => Request()->url,
        ];
        $this->Navbar->EditData($id, $data);
        return redirect()->route('navbar')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $this->Navbar->DeleteData($id);
        return redirect()->route('navbar')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
