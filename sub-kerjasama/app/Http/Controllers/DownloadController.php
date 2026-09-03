<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\DownloadModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DownloadController extends Controller
{
	public function index()
	{
		$data['download'] = DB::table('tb_downloadtemplate')
			->leftjoin('tb_user', 'tb_downloadtemplate.user_id', '=', 'tb_user.id')
			->get();
		return view('page.download.index', $data);
	}
	public function input()
	{
		$data['download'] = DB::table('tb_downloadtemplate')->get();
		return view('page.download.add', $data);
	}

	public function simpan(Request $r)
	{
		$validator = Validator::make($r->all(), [
			'title' => 'required',
			'url' => 'required',

		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		$file = $r->file('url');
		if ($file) {
			$fileName = $file->getClientOriginalName();
			$file->move('download/', $fileName);
			$fileName = asset('/') . 'download/' . $fileName;
		} else {
			$fileName =  $r->url;
		}
		$thumbnail = $r->file('thumbnail');
		if ($thumbnail) {
			$thumbnailName = $thumbnail->getClientOriginalName();
			$thumbnail->move('gambar/template/', $thumbnailName);
			$thumbnailName = asset('/') . 'gambar/template/' . $thumbnailName;
		} else {
			$thumbnailName =  $r->thumbnail;
		}
		$user = Auth::user()->id;

		$simpan = DownloadModel::insert([
			'user_id' => $user,
			'title' => $r->title,
			'url' => $fileName,
			'thumbnail' => $thumbnailName,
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
		$data['download'] = DB::table('tb_downloadtemplate')->where('download_id', $id)->first();

		return view('page.download.update', $data);
	}
	public function update(Request $r, $id)
	{
		$validator = Validator::make($r->all(), [
			'title' => 'required',
			'url' => 'required',
		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}
		$user = Auth::user()->id;

		$simpan = DownloadModel::where('download_id', $id)->update([
			'user_id' => $user,
			'title' => $r->title,
			'url' => $r->url,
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
		$hapus = DB::table('tb_downloadtemplate')->where('download_id', $id)->delete();
		if ($hapus == TRUE) {
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		} else {
			return response()->json('error', 'Data Gagal Dihapus');
		}
	}
}
