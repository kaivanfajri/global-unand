<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\PimpinanModel;
use Illuminate\Support\Facades\DB;

class PimpinanController extends Controller
{
	public function index()
	{
		$data['pimpinan'] = DB::table('tb_pimpinan')->get();
		return view('page.pimpinan.index', $data);
	}

	public function input()
	{
		$data['pimpinan'] = DB::table('tb_pimpinan')->get();
		return view('page.pimpinan.add', $data);
	}

	public function simpan(Request $r)
	{
		$validator = Validator::make($r->all(), [
			'nama' => 'required',
			'jabatan' => 'required',
			'prioritas' => 'required',
			'thumbnail' => 'required|mimes:jpg,jpeg,png,bmp,tiff |max:4096'
		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		$file = $r->file('thumbnail');
		if ($file) {
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/pimpinan/', $fileName);
		}


		$simpan = PimpinanModel::insert([
			'nama' => $r->nama,
			'jabatan' => $r->jabatan,
			'prioritas' => $r->prioritas,
			'thumbnail' => $fileName ?? '-',
			'created_at' => NOW()

		]);

		if ($simpan == TRUE) {
			return redirect()->route('pimpinan')->with('success', 'Data Berhasil Disimpan');
		} else {
			return redirect()->route('addpimpinan')->with('error', 'Data Gagal Disimpan');
		}
	}



	public function edit($id)
	{
		$data['pimpinan'] = DB::table('tb_pimpinan')->where('pimpinan_id', $id)->first();

		return view('page.pimpinan.update', $data);
	}
	public function update(Request $r, $id)
	{
		$validator = Validator::make($r->all(), [
			'nama' => 'required',
			'jabatan' => 'required',
			'prioritas' => 'required',
		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		$file = $r->file('thumbnail');
		if ($file) {
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/pimpinan/', $fileName);
		}

		if ($file) {
			$simpan = PimpinanModel::where('pimpinan_id', $id)->update([
				'nama' => $r->nama,
				'jabatan' => $r->jabatan,
				'prioritas' => $r->prioritas,
				'thumbnail' => $fileName,
				'updated_at' => NOW()
			]);
		} else {
			$simpan = PimpinanModel::where('pimpinan_id', $id)->update([
				'nama' => $r->nama,
				'jabatan' => $r->jabatan,
				'prioritas' => $r->prioritas,
				'updated_at' => NOW()
			]);
		}

		if ($simpan == TRUE) {
			return redirect()->route('pimpinan')->with('success', 'Data Berhasil Update');
		} else {
			return redirect()->back()->with('error', 'Data Gagal Update');
		}
	}


	public function hapus($id)
	{
		$hapus = DB::table('tb_pimpinan')->where('pimpinan_id', $id)->delete();
		if ($hapus == TRUE) {
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		} else {
			return response()->json('error', 'Data Gagal Dihapus');
		}
	}
}
