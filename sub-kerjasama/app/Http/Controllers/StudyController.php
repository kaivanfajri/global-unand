<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\StudyModel;
use Illuminate\Support\Facades\DB;  

class StudyController extends Controller
{
	public function index(){
		$data['study']= DB::table('tb_study') ->get();
		return view('page.study.index',$data); 
	}

	public function input(){
		$data['study']= DB::table('tb_study') ->get();
		return view ('page.study.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'link' => 'required',
			'thumbnail' => 'required|mimes:jpg,jpeg,png,bmp,tiff |max:4096'
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$file = $r->file('thumbnail');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/study/', $fileName);
		}
		

		$simpan= StudyModel::insert([
			'title'=> $r->title,
			'link'=> $r->link,
			'thumbnail'=>$fileName ?? '-',
			'information'=> $r->information,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('study')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addstudy')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['study'] = DB::table('tb_study')->where('study_id',$id)->first();

		return view ('page.study.update',$data);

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

		$file = $r->file('thumbnail');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/study/', $fileName);
		}

		if($file){
		$simpan= StudyModel::where('study_id',$id)->update([
			'title'=> $r->title,
			'link'=> $r->link,
			'thumbnail'=>$fileName ,
			'information'=> $r->information,
            'updated_at'=> NOW()
		]);			

		}else{
		$simpan= StudyModel::where('study_id',$id)->update([
			'title'=> $r->title,
			'link'=> $r->link,
			'information'=> $r->information,
			'updated_at'=> NOW()
		]);
		}

		if($simpan == TRUE){
			return redirect()->route('study')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_study')->where('study_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}