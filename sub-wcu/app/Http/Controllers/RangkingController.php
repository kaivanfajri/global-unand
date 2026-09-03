<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\RangkingModel;
use Illuminate\Support\Facades\DB;  

class RangkingController extends Controller
{
	public function index(){
		$data['rangking']= DB::table('tb_rangking') ->get();
		return view('page.rangking.index',$data); 
	}

	public function input(){
		$data['rangking']= DB::table('tb_rangking') ->get();
		return view ('page.rangking.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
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
			$file->move('gambar/rangking/', $fileName);
		}
		

		$simpan= RangkingModel::insert([
			'title'=> $r->title,
			'thumbnail'=>$fileName ?? '-',
			'rangking'=> $r->rangking,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('rangking')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addrangking')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['rangking'] = DB::table('tb_rangking')->where('rangking_id',$id)->first();

		return view ('page.rangking.update',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$file = $r->file('thumbnail');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/rangking/', $fileName);
		}

		if($file){
		$simpan= RangkingModel::where('rangking_id',$id)->update([
			'title'=> $r->title,
			'thumbnail'=>$fileName ,
			'rangking'=> $r->rangking,
            'updated_at'=> NOW()
		]);			

		}else{
		$simpan= RangkingModel::where('rangking_id',$id)->update([
			'title'=> $r->title,
			'rangking'=> $r->rangking,
			'updated_at'=> NOW()
		]);
		}

		if($simpan == TRUE){
			return redirect()->route('rangking')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_rangking')->where('rangking_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}
