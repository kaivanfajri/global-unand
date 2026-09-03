<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\SliderModel;
use Illuminate\Support\Facades\DB;  


class SliderController extends Controller
{
	public function index(){
		$data['slider']= DB::table('tb_slider') ->get();
		return view('page.slider.index',$data); 
	}

	public function input(){
		$data['slider']= DB::table('tb_slider') ->get();
		return view ('page.slider.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'thumbnail' => 'required|mimes:jpg,jpeg,png,bmp,tiff'
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$file = $r->file('thumbnail');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/slider/', $fileName);
		}
		

		$simpan= SliderModel::insert([
			'title'=> $r->title,
			'thumbnail'=>$fileName ?? '-',
			'btn_url'=> $r->btn_url,
			'btn_text'=> $r->btn_text,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('slider')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addslider')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['slider'] = DB::table('tb_slider')->where('slider_id',$id)->first();
		$data['slider_id'] = DB::table('tb_slider')->get();

		return view ('page.slider.update',$data);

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
			$file->move('gambar/slider/', $fileName);
		}

		if($file){
		$simpan= SliderModel::where('slider_id',$id)->update([
			'title'=> $r->title,
			'thumbnail'=>$fileName ,
			'btn_url'=> $r->btn_url,
			'btn_text'=> $r->btn_text,
            'updated_at'=> NOW()
		]);			

		}else{
		$simpan= SliderModel::where('slider_id',$id)->update([
			'title'=> $r->title,
			'updated_at'=> NOW()
		]);
		}

		if($simpan == TRUE){
			return redirect()->route('slider')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_slider')->where('slider_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}