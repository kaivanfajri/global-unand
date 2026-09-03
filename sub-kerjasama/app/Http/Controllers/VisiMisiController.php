<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\VisiMisiModel;
use Illuminate\Support\Facades\DB;

class VisiMisiController extends Controller
{

	public function edit($id)
	{
		$data['vm'] = DB::table('tb_visi_misi')->where('vm_id', $id)->first();
		return view('page.visimisi.index', $data);
	}

	public function update(Request $r, $id)
	{
		$validator = Validator::make($r->all(), [
			'visi' => 'required',
			'misi' => 'required',
		]);
		$simpan = VisiMisiModel::where('vm_id', $id)->update([
			'visi' => $r->visi,
			'misi' => $r->misi,
			'updated_at' => NOW()

		]);
		if ($simpan == TRUE) {
			return redirect()->route('vm', 1)->with('success', 'Data Berhasil Update');
		} else {
			return redirect()->back()->with('error', 'Data Gagal Update');
		}
	}
}
