<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    private $Menu;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Menu = new Menu();
    }
    public function index()
    {
        $data = [
            'menus' => $this->Menu->TampilData(),
        ];
        return view('Admin.Menu.index', $data);
    }

    public function tambah()
    {
        $data = [
            'menus' => $this->Menu->TampilData(),
        ];
        return view('Admin.Menu.tambah', $data);
    }

    public function insert()
    {
        Request()->validate([
            'title' => 'required',
            'url' => 'required|unique:menus,url',
        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'url.required' => 'Url Wajib Diisi !!',
            'url.unique' => 'Url Telah Ada !!',
        ]);

        $data = [
            'title' => Request()->title,
            'url' => Request()->url,
            'parent_id' => Request()->parent_id,
        ];

        $this->Menu->TambahData($data);
        return redirect()->route('menu')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'menus' => $this->Menu->DetailData($id),
            'menuss' => $this->Menu->TampilData(),
        ];
        return view('Admin.Menu.edit', $data);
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
            'title' => Request()->title,
            'parent_id' => Request()->parent_id,
            'url' => Request()->url,
        ];

        $this->Menu->EditData($id, $data);
        return redirect()->route('menu')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $this->Menu->HapusData($id);
        return redirect()->route('menu')->with('pesan', 'Data Berhasil Dihapus');
    }
}
