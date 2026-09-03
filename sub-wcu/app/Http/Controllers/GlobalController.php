<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\GlobalModel;
use Illuminate\Support\Facades\DB;  

class GlobalController extends Controller
{
	public function index(){
		$data['global']= DB::table('tb_global') ->get();
		return view('page.global.index',$data); 
	}

	public function input(){
		$data['global']= DB::table('tb_global') ->get();
		return view ('page.global.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'link' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$simpan= GlobalModel::insert([
			'title'=> $r->title,
			'link'=> $r->link,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('global')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addglobal')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['global'] = DB::table('tb_global')->where('global_id',$id)->first();

		return view ('page.global.update',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'link' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$simpan= GlobalModel::where('global_id',$id)->update([
			'title'=> $r->title,
			'link'=> $r->link,
			'updated_at'=> NOW()
		]);

		if($simpan == TRUE){
			return redirect()->route('global')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_global')->where('global_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}
