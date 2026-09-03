<?php

namespace App\Http\Controllers;

use App\Models\KerjasamaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KerjasamaController extends Controller
{
    //
    public function kerjasama()
    {
        $data = DB::table('tb_kerjasamapage')->first();
        return view('landing_page.kerjasama.kerjasama', compact('data'));
    }
    public function mekanisme()
    {
        $data = DB::table('tb_mekanisme')->first();
        return view('landing_page.kerjasama.mekanisme', compact('data'));
    }
    public function mitra()
    {

        $data = DB::table('tb_mitra')
            ->join('tb_kriteriamitra', 'tb_mitra.kriteriamitra_id', '=', 'tb_kriteriamitra.id')
            ->whereNotNull('tb_mitra.logo')
            ->where('tb_mitra.logo', '!=', '')
            ->select('tb_kriteriamitra.klasifikasimitra', 'tb_mitra.*')
            ->get()
            ->groupBy('klasifikasimitra');


        $mitra_ln = DB::table('tb_mitra')
            ->join('tb_kriteriamitra', 'tb_mitra.kriteriamitra_id', '=', 'tb_kriteriamitra.id')
            ->whereNotNull('tb_mitra.logo')
            ->where('tb_mitra.logo', '!=', '')
            ->where('negara_id', '!=', 1)
            ->select('tb_kriteriamitra.klasifikasimitra', 'tb_mitra.*')
            ->get();

        $mitra_dn = DB::table('tb_mitra')
            ->join('tb_kriteriamitra', 'tb_mitra.kriteriamitra_id', '=', 'tb_kriteriamitra.id')
            ->whereNotNull('tb_mitra.logo')
            ->where('tb_mitra.logo', '!=', '')
            ->where('negara_id', 1)
            ->select('tb_kriteriamitra.klasifikasimitra', 'tb_mitra.*')
            ->get();

        return view('landing_page.kerjasama.daftarmitra', compact(['data', 'mitra_dn', 'mitra_ln']));
    }
    public function template()
    {
        $data = DB::table('tb_downloadtemplate')->get();
        return view('landing_page.kerjasama.template', compact('data'));
    }

    public function editkerjasama($id)
    {
        $data['kerjasama'] = DB::table('tb_kerjasamapage')->where('kerjasama_id', $id)->first();
        return view('page.kerjasama.index', $data);
    }

    public function updatekerjasama(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'deskripsi' => 'required',
        ]);
        $simpan = KerjasamaModel::where('kerjasama_id', $id)->update([
            'deskripsi' => $r->deskripsi,
            'updated_at' => NOW()

        ]);
        if ($simpan == TRUE) {
            return redirect()->route('cooperation', 1)->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }

    public function searchMitra(Request $request)
    {
        $query = $request->input('query');

        if ($query == '') {
            return redirect()->route('daftar_mitra');
        }

        $data = DB::table('tb_mitra')
            ->join('tb_kriteriamitra', 'tb_mitra.kriteriamitra_id', '=', 'tb_kriteriamitra.id')
            ->where('tb_mitra.nama', 'LIKE', "%{$query}%")
            ->whereNotNull('tb_mitra.logo')
            ->where('tb_mitra.logo', '!=', '')
            ->select('tb_kriteriamitra.klasifikasimitra', 'tb_mitra.*')
            ->get();

        return view('landing_page.kerjasama.daftarmitra', compact('data'));
    }
}
