<?php

namespace App\Http\Controllers;

use App\Models\homeContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;



class HomeUserContent extends Controller
{
    private $homeContent;
    public function __construct()
    {
        $this->homeContent = new homeContent();
        $this->middleware('auth');
    }

    public function index()
    {

        $data['content']=DB::table('home_content')->get();
        return view('admin.home user content.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function tambah()
    {
        return view('admin.home user content.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function insert(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'content' => 'required',

        ], [
            'content.required' => '⚠ Content Wajib Diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = homeContent::insert([
            'content' => $r->content,
            'created_at' => NOW()
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('home_content')->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }

    }

    public function edit($id)
    {

        $data['content'] = DB::table('home_content')->where('id', $id)->first();
        return view('admin.home user content.update', $data);


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'content' => 'required',

        ], [
            'content.required' => '⚠ Content Wajib Diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }


        $simpan = homeContent::where('id', $id)->update([
            'content' => $r->content,
            'updated_at' => NOW()
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('home_content')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function hapus($id)
    {
        $this->homeContent->DeleteData($id);
        return redirect()->route('home_content')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
