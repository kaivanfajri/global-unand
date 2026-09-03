<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\MekanismeModel;
use Illuminate\Support\Facades\DB;

class MekanismeController extends Controller
{

	public function edit($id)
	{
		$data['mekanisme'] = DB::table('tb_mekanisme')->where('mekanisme_id', $id)->first();
		return view('page.mekanisme.index', $data);
	}

	public function update(Request $r, $id)
	{
		$validator = Validator::make($r->all(), [
			'pengajuan' => 'required',
			'mou' => 'required',
			'moa' => 'required',
		]);
		$simpan = MekanismeModel::where('mekanisme_id', $id)->update([
			'pengajuan' => $r->pengajuan,
			'mou' => $r->mou,
			'moa' => $r->moa,
			'updated_at' => NOW()

		]);
		if ($simpan == TRUE) {
			return redirect()->route('mechanism', 1)->with('success', 'Data Berhasil Update');
		} else {
			return redirect()->back()->with('error', 'Data Gagal Update');
		}
	}
}
