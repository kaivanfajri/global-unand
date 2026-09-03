<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    private $Page;
    private $Menu;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Page = new Page();
        $this->Menu = new Menu();
    }
    public function index()
    {
        $data = [
            'pages' => $this->Page->TampilData(),
        ];
        return view('Admin.Page.index', $data);
    }

    public function tambah()
    {
        $data = [
            'menus' => $this->Menu->TampilData(),
        ];
        return view('Admin.Page.tambah', $data);
    }

    public function insert()
    {
        Request()->validate([
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:1024',
            'menu_id' => 'required',
            'title' => 'required',
            'konten' => 'required',
            'tanggal' => 'required',
        ], [
            'thumbnail.required' => 'Thumbnail Wajib Diisi !!',
            'menu_id.required' => 'Menu Wajib Diisi !!',
            'title.required' => 'Title Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Wajib Diisi !!',
        ]);

        $file = Request()->thumbnail;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);
    
    	$input = Request()->video;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantiKe = "https://www.youtube.com/embed/";

        $data = [
            'thumbnail' => $fileName,
            'menu_id' => Request()->menu_id,
            'title' => Request()->title,
            'konten' => Request()->konten,
            'tanggal' => Request()->tanggal,
            'user_id' => Auth::user()->id,
        	'video' => str_replace($gantiDari, $gantiKe, $input),
        ];

        $this->Page->TambahData($data);
        return redirect()->route('page')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'pages' => $this->Page->DetailData($id),
            'menus' => $this->Menu->TampilData(),
        ];
        return view('Admin.Page.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'thumbnail' => 'mimes:jpg,jpeg,png|max:1024',
            'menu_id' => 'required',
            'title' => 'required',
            'konten' => 'required',
            'tanggal' => 'required',
        ], [
            'menu_id.required' => 'Menu Wajib Diisi !!',
            'title.required' => 'Title Wajib Diisi !!',
            'konten.required' => 'Konten Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Wajib Diisi !!',
        ]);
    
    	$input = Request()->video;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantiKe = "https://www.youtube.com/embed/";

        if (Request()->thumbnail <> "") {
            $file = Request()->thumbnail;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'thumbnail' => $fileName,
                'menu_id' => Request()->menu_id,
                'title' => Request()->title,
                'konten' => Request()->konten,
                'tanggal' => Request()->tanggal,
                'user_id' => Auth::user()->id,
            	'video' => str_replace($gantiDari, $gantiKe, $input),
            ];
            $this->Page->EditData($id, $data);

        }else{
            $data = [
                'menu_id' => Request()->menu_id,
                'title' => Request()->title,
                'konten' => Request()->konten,
                'tanggal' => Request()->tanggal,
                'user_id' => Auth::user()->id,
            	'video' => str_replace($gantiDari, $gantiKe, $input),
            ];
            $this->Page->EditData($id, $data);
        }

        return redirect()->route('page')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $page = $this->Page->DetailData($id);
        if ($page->thumbnail <> "") {
            unlink(public_path('assets/foto') . '/' . $page->thumbnail);
        }
        $this->Page->HapusData($id);
        return redirect()->route('page')->with('pesan', 'Data Berhasil Dihapus');
    }

}
