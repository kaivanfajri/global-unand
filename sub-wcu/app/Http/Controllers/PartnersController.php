<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\PartnersModel;
use Illuminate\Support\Facades\DB;  

class PartnersController extends Controller
{
	public function index(){
		$data['partners']= DB::table('tb_partners') ->get();
		return view('page.partners.index',$data); 
	}
	public function indexhome(){
		$data['partner']= DB::table('tb_partners') ->get();
		return view('landing_page.partner',$data); 
	}

	public function input(){
		$data['partners']= DB::table('tb_partners') ->get();
		return view ('page.partners.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'thumbnail' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}
    $file = $r->file('thumbnail');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/partners/', $fileName);
		}
		

		$simpan= PartnersModel::insert([
			'title'=> $r->title,
			'thumbnail'=>$fileName ?? '-',
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('partners')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addpartners')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['partners'] = DB::table('tb_partners')->where('partners_id',$id)->first();

		return view ('page.partners.update',$data);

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
			$file->move('gambar/partners/', $fileName);
		}

		if($file){
			$simpan= PartnersModel::where('partners_id',$id)->update([
			'title'=> $r->title,
			'thumbnail'=>$fileName ,
            'updated_at'=> NOW()
		]);			

		}else{
			$simpan= PartnersModel::where('partners_id',$id)->update([
			'title'=> $r->title,
			'updated_at'=> NOW()
		]);
		}

		if($simpan == TRUE){
			return redirect()->route('partners')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_partners')->where('partners_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}