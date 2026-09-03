<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TentangKamiModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class TentangKamiController extends Controller
{

	public function edit($id)
	{
		$data['tentangkami'] = DB::table('tb_tentangkami')->where('tentangkami_id', $id)->first();
		return view('page.tentangkami.index', $data);
	}

	public function update(Request $r, $id)
	{
		$validator = Validator::make($r->all(), [
			'bksdm' => 'required',
			'skrektor' => 'required',
			'tujuan' => 'required',
		]);
		$simpan = TentangKamiModel::where('tentangkami_id', $id)->update([
			'bksdm' => $r->bksdm,
			'skrektor' => $r->skrektor,
			'tujuan' => $r->tujuan,
			'updated_at' => NOW()

		]);
		if ($simpan == TRUE) {
			return redirect()->route('tentangkami', 1)->with('success', 'Data Berhasil Update');
		} else {
			return redirect()->back()->with('error', 'Data Gagal Update');
		}
	}
}
