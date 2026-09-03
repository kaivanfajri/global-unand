<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\NavbarModel;
use Illuminate\Support\Facades\DB;  

class NavbarController extends Controller
{
	public function index(){
		$data['navbar']= DB::select(DB::Raw("
			SELECT n.*, p.title as ortu 
			FROM tb_navbar n 
			LEFT JOIN tb_navbar p
			ON n.parent_id = p.navbar_id
		"));

		return view('page.navbar.index',$data); 
	}

	public function input(){
		$data['navbar']= DB::table('tb_navbar') ->get();
		return view ('page.navbar.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'url' => 'required',
			
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$simpan= NavbarModel::insert([
			'title'=> $r->title,
			'url'=> $r->url,
			'parent_id'=>$r->parent_id,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('navbar')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addnavbar')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['navbar'] = DB::table('tb_navbar')->where('navbar_id',$id)->first();
		$data['navbar_id'] = DB::table('tb_navbar')->get();

		return view ('page.navbar.update',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'url' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		

		$simpan= NavbarModel::where('navbar_id',$id)->update([
			'title'=> $r->title,
			'url'=> $r->url,
			'parent_id'=>$r->parent_id,
            'updated_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('navbar')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_navbar')->where('navbar_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}

}
