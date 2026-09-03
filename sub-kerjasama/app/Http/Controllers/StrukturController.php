<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\StrukturModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StrukturController extends Controller
{

	public function edit($id)
	{
		$data['struktur'] = DB::table('tb_struktur')->where('struktur_id', $id)->first();
		return view('page.struktur.index', $data);
	}

	public function update(Request $r, $id)
	{
		$validator = Validator::make($r->all(), [
			'thumbnail' => 'required|mimes:png,jpg,jpeg,bmf,tiff',
		]);

		$file = $r->file('thumbnail');
		if ($file) {
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/struktur/', $fileName);
		}

		$simpan = StrukturModel::where('struktur_id', $id)->update([
			'thumbnail' => $fileName ?? '-',
			'updated_at' => NOW()

		]);
		if ($simpan == TRUE) {
			return redirect()->route('structure', 1)->with('success', 'Data Berhasil Update');
		} else {
			return redirect()->back()->with('error', 'Data Gagal Update');
		}
	}
}
