<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\PagesModel;
use Illuminate\Support\Facades\DB;  
use Illuminate\Support\Facades\Auth;

class PagesController extends Controller
{
	public function index(){
		$data['pages']= DB::table('tb_pages') 
        ->leftjoin('tb_user', 'tb_pages.user_id','=','tb_user.id')
        ->leftjoin('tb_navbar', 'tb_pages.navbar_id','=','tb_navbar.navbar_id')
        ->select(['*','tb_navbar.title as menu_navbar','tb_pages.title as menu_pages'])
		->get();
		return view('page.pages.index',$data); 
	}

	public function namaroute($nama_route){
		$data['pages']= DB::table('tb_pages')
        ->leftjoin('tb_navbar', 'tb_pages.navbar_id','=','tb_navbar.navbar_id')
        ->select(['*','tb_navbar.title as menu_navbar','tb_pages.title as menu_pages'])
		->where('tb_navbar.url', 'LIKE', '%'.$nama_route)
		->get();

		$data['ptitle'] = DB::table('tb_navbar')
		->where('tb_navbar.url', 'LIKE', '%'.$nama_route)
		->first();

		$data['news_populer']= DB::table('tb_news')
		->orderBy('view', 'DESC')
		->skip(0)
		->take(5)
		->get();
    
    	if (!$data['ptitle']) return abort(404);
    
		return view('landing_page.pages',$data); 
	}

	public function detailpages($id){

		$update= PagesModel::where('pages_id',$id)
		->increment('view');

		$data['pages'] = DB::table('tb_pages')
		->leftjoin('tb_user', 'tb_pages.user_id','=','tb_user.id')
		->where('pages_id',$id)->first();
		$data['news_populer']= DB::table('tb_news')
		->orderBy('view', 'DESC')
		->skip(0)
		->take(5)
		->get();

		return view ('landing_page.detailpages',$data);

	}


	public function input(){
		$data['pages']= DB::table('tb_pages') ->get();
		$data['navbar']= DB::table('tb_navbar') ->get();
		return view ('page.pages.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'content' => 'required',
			'navbar_id' => 'required',
			'date' => 'required',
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
			$file->move('gambar/pages/', $fileName);
		}
		$user = Auth::user()->id;

		$simpan= PagesModel::insert([
			'user_id'=> $user,
			'navbar_id'=> $r->navbar_id,
			'title'=> $r->title,
			'content'=> $r->content,
			'date'=> $r->date,
			'view'=> 0,
			'thumbnail'=>$fileName ?? '-',
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('pages')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addpages')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['pages'] = DB::table('tb_pages')->where('pages_id',$id)->first();
		$data['navbar']= DB::table('tb_navbar') ->get();
		return view ('page.pages.update',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'content' => 'required',
			'navbar_id' => 'required',
			'date' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$file = $r->file('thumbnail');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/pages/', $fileName);
		}
		$user = Auth::user()->id;

		if($file){
		$simpan= PagesModel::where('pages_id',$id)->update([
			'user_id'=> $user,
			'navbar_id'=> $r->navbar_id,
			'title'=> $r->title,
			'content'=> $r->content,
			'view'=> 0,
			'date'=> $r->date,
			'thumbnail'=>$fileName ?? '-',
            'updated_at'=> NOW()
		]);			

		}else{
		$simpan= PagesModel::where('pages_id',$id)->update([
			'user_id'=> $user,
			'navbar_id'=> $r->navbar_id,
			'title'=> $r->title,
			'content'=> $r->content,
			'date'=> $r->date,
			'view'=> 0,
			'updated_at'=> NOW()
		]);
		}

		if($simpan == TRUE){
			return redirect()->route('pages')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_pages')->where('pages_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}
