<?php

namespace App\Http\Controllers;

use App\Models\PengajuanModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PengajuanController extends Controller
{
    //
    public function index()
    {
        return view('landing_page.kerjasama.pengajuan');
    }

    public function tambahpengajuan(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'nomordokumen' => 'required',
            'judulkerjasama' => 'required',
            'deskripsi' => 'required',
            'tglberakhir' => 'required',
            'instansi' => 'required',
            'dokumen' => 'required|mimes:pdf,doc,docx |max:4096'
        ],[
            'nomordokumen.required' => 'Nomor dokumen wajib diisi',
            'judulkerjasama.required' => 'Judul Kerjasama wajib diisi',
            'deskripsi.required' => 'Deskripsi wajib diisi',
            'tglberakhir.required' => 'Lama berlaku wajib diisi',
            'dokumen.required' => 'Dokumen  wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('dokumen');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('document/pengajuan', $fileName);
        }


        $simpan = PengajuanModel::insert([
            'nomordokumen' => $r->nomordokumen,
            'judulkerjasama' => $r->judulkerjasama,
            'deskripsi' => $r->deskripsi,
            'tglawal' => $r->tglawal,
            'tglberakhir' => $r->tglberakhir,
            'instansi' => $r->instansi,
            'dokumen' => $fileName ?? '-',
            'status' => 4,
            'created_at' => NOW()

        ]);

        if ($simpan == TRUE) {
            return redirect()->route('pengajuandata')->with('success', 'Data Pengajuan Berhasil Disimpan');
        } else {
            return redirect()->route('pengajuandata')->with('error', 'Data Gagal Disimpan');
        }
    }

    public function pengajuan()
    {
        $data['pengajuan'] = DB::table('tb_pengajuan')
            ->join('tb_statuskerjasama', 'tb_pengajuan.status', '=', 'tb_statuskerjasama.statuskerjasama_id')
            ->get();
        return view('page.pengajuan.index', $data);
    }

    public function editpengajuan($id)
    {
        $data['pengajuan'] = DB::table('tb_pengajuan')->where('pengajuan_id', $id)->first();
        $data['status'] = DB::table('tb_statuskerjasama')->get();
        return view('page.pengajuan.update', $data);
    }

    public function updatepengajuan(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'nomordokumen' => 'required',
            'judulkerjasama' => 'required',
            'deskripsi' => 'required',
            'tglawal' => 'required',
            'tglberakhir' => 'required',
            'instansi' => 'required',
            // 'dokumen' => 'required|mimes:pdf,doc,docx |max:4096',
            'status' => 'required'
        ],[
            'nomordokumen.required' => 'Nomor dokumen wajib diisi',
            'judulkerjasama.required' => 'Judul Kerjasama wajib diisi',
            'deskripsi.required' => 'Deskripsi wajib diisi',
            'tglberakhir.required' => 'Lama berlaku wajib diisi',
            // 'dokumen.required' => 'Dokumen  wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('dokumen');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('document/pengajuan', $fileName);
        }


        if ($file) {
            $simpan = PengajuanModel::where('pengajuan_id', $id)->update([
                'nomordokumen' => $r->nomordokumen,
                'judulkerjasama' => $r->judulkerjasama,
                'deskripsi' => $r->deskripsi,
                'tglawal' => $r->tglawal,
                'tglberakhir' => $r->tglberakhir,
                'instansi' => $r->instansi,
                'dokumen' => $fileName,
                'status' => $r->status,
                'updated_at' => NOW()
            ]);
        } else {
            $simpan = PengajuanModel::where('pengajuan_id', $id)->update([
                'nomordokumen' => $r->nomordokumen,
                'judulkerjasama' => $r->judulkerjasama,
                'deskripsi' => $r->deskripsi,
                'tglawal' => $r->tglawal,
                'tglberakhir' => $r->tglberakhir,
                'instansi' => $r->instansi,
                'status' => $r->status,
                'updated_at' => NOW()
            ]);
        }


        if ($simpan == TRUE) {
            return redirect()->route('pengajuan')->with('success', 'Data Berhasil Diupdate');
        } else {
            return redirect()->route('pengajuan')->with('error', 'Data Gagal Diupdate');
        }
    }

    public function deletepengajuan($id)
    {
        $hapus = DB::table('tb_pengajuan')->where('pengajuan_id', $id)->delete();
        if ($hapus == TRUE) {
            return response()->json(['success' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json('error', 'Data Gagal Dihapus');
        }
    }

    public function downloadpengajuan($id)
    {


        $data = PengajuanModel::where('pengajuan_id', $id)->first();
        $path = public_path('document/pengajuan/' . $data->dokumen);
        return response()->download($path);
    }
}
