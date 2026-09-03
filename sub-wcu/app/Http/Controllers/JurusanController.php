<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\FakultasModel;
use App\Models\JurusanModel;



class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['jurusan'] = DB::table('tb_jurusan')
        ->select('*', 'tb_jurusan.id as id')
        ->join('tb_fakultas', 'tb_jurusan.id_fakultas', '=', 'tb_fakultas.id')
        ->orderBy('tb_fakultas.id', 'desc')
        ->get();
        return view('page.jurusan.index',$data);
    }

    public function add_jurusan()
    {
        $data['fakultas'] = DB::table('tb_fakultas')->get();

        return view('page.jurusan.add', $data);
    }


    public function simpan_jurusan(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'id_fakultas' => 'required',
            'nama_jurusan' => 'required',

        ], [
            'id_fakultas.required' => '⚠ Fakultas wajib dipiih',
            'nama_jurusan.required' => '⚠ Nama jurusan wajib diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = JurusanModel::insert([
            'id_fakultas' => $r->id_fakultas,
            'nama_jurusan' => $r->nama_jurusan,
            'created_at' => NOW()
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('jurusan')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }

    }

    public function edit_jurusan($id)
    {
        $data = [
            'jurusan' => DB::table('tb_jurusan')
                ->where('id', $id)
                ->first(),
            'fakultas' => DB::table('tb_fakultas')
                ->get()


        ];

        return view('page.jurusan.update', $data);
    }

    public function update_jurusan(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'id_fakultas' => 'required',
            'nama_jurusan' => 'required',

        ], [
            'id_fakultas.required' => '⚠ Fakultas wajib dipiih',
            'nama_jurusan.required' => '⚠ Nama jurusan wajib diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = JurusanModel::where('id', $id)->update([
            'id_fakultas' => $r->id_fakultas,
            'nama_jurusan' => $r->nama_jurusan,
            'created_at' => NOW()
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('jurusan')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }

    }

    public function hapus_jurusan($id)
    {
        $hapus = DB::table('tb_jurusan')->where('id', $id)->delete();
        if ($hapus == TRUE) {
            return response()->json(['success' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json('error', 'Data Gagal Dihapus');
        }
    }







    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
