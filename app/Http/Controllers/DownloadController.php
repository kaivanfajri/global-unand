<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\downloadModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;


class DownloadController extends Controller
{
    private $Download;
    public function __construct()
    {
        $this->Download = new Download();
        $this->middleware('auth');
    }
    public function index()
    {
        $data['download'] = DB::table('tb_download')->get();

        return view('admin.download.download', $data);
    }

    public function indexhome()
    {
        $data['download'] = DB::table('tb_download')->get();
        return view('user.download.download', $data);
    }

    public function tambah()
    {
        return view('admin.download.create');
    }
    public function insert(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'title' => 'required',
            'url' => 'required',

        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'url.required' => 'URL/File tidak boleh kosong !!',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('url');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('dokumen/', $fileName);
            $fileName = asset('/') . 'dokumen/' . $fileName;
        } else {
            $fileName =  $r->url;
        }


        $simpan = DownloadModel::insert([
            'title' => $r->title,
            'url' => $fileName,
            'created_at' => NOW()

        ]);

        if ($simpan == TRUE) {
            return redirect()->route('download')->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->route('adddownload')->with('error', 'Data Gagal Disimpan');
        }
    }
    public function edit($id)
    {
        $data['download'] = DB::table('tb_download')->where('download_id', $id)->first();

        return view('admin.download.update', $data);
    }
    public function update(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'title' => 'required',
            'url' => 'required',

        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'url.required' => 'URL/File tidak boleh kosong !!',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('url');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('dokumen/', $fileName);
            $fileName = asset('/') . 'dokumen/' . $fileName;
        } else {
            $fileName =  $r->url;
        }

        $simpan = DownloadModel::where('download_id', $id)->update([
            'title' => $r->title,
            'url' => $fileName,
            'updated_at' => NOW()

        ]);

        if ($simpan == TRUE) {
            return redirect()->route('download')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }
    public function hapus($id)
    {

        $hapus = DB::table('tb_download')->where('download_id', $id)->delete();

        return redirect()->route('download')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
