<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\CountryModel;
use Illuminate\Support\Facades\DB;  

class CountryController extends Controller
{
	public function index(){
		$data['country']= DB::table('tb_country') ->get();
		return view('page.country.index',$data); 
	}

	public function input(){
		$data['country']= DB::table('tb_country') ->get();
		return view ('page.country.add',$data);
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
			$file->move('gambar/country/', $fileName);
		}
		

		$simpan= CountryModel::insert([
			'title'=> $r->title,
			'link'=> $r->link,
			'thumbnail'=>$fileName ?? '-',
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('country')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addcountry')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['country'] = DB::table('tb_country')->where('country_id',$id)->first();

		return view ('page.country.update',$data);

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
			$file->move('gambar/country/', $fileName);
		}

		if($file){
		$simpan= CountryModel::where('country_id',$id)->update([
			'title'=> $r->title,
			'link'=> $r->link,
			'thumbnail'=>$fileName ,
            'updated_at'=> NOW()
		]);			

		}else{
		$simpan= CountryModel::where('country_id',$id)->update([
			'title'=> $r->title,
			'link'=> $r->link,
			'updated_at'=> NOW()
		]);
		}

		if($simpan == TRUE){
			return redirect()->route('country')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_country')->where('country_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}

