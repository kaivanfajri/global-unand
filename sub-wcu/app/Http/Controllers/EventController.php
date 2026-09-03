<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\EventModel;
use Illuminate\Support\Facades\DB;  
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
	public function index(){
		
		$data['event']= DB::table('tb_event') 
        ->leftjoin('tb_user', 'tb_event.user_id','=','tb_user.id')
		->get();
		return view('page.event.index',$data); 
	}

	public function indexhome(){
		
		$data['event']= DB::table('tb_event') 
		->get();

		$data['news_populer']= DB::table('tb_news')
		->orderBy('view', 'DESC')
		->skip(0)
		->take(5)
		->get();
		return view('landing_page.event',$data); 
	}

	public function detailevent($id){

		$update= EventModel::where('event_id',$id)
		->increment('view');

		$data['event'] = DB::table('tb_event')
		->leftjoin('tb_user', 'tb_event.user_id','=','tb_user.id')
		->where('event_id',$id)->first();
		$data['news_populer']= DB::table('tb_news')
		->orderBy('view', 'DESC')
		->skip(0)
		->take(5)
		->get();

		return view ('landing_page.detailevent',$data);

	}

	public function input(){
		$data['event']= DB::table('tb_event') ->get();
		return view ('page.event.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'content' => 'required',
			'date' => 'required',
			'thumbnail' => 'required|image|max:4096',
			
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$file = $r->file('thumbnail');
		$fileName = $file->getClientOriginalName();
		$file->move('gambar/event/', $fileName);
		$user = Auth::user()->id;
	
		$simpan= EventModel::insert([
			'user_id'=> $user,
			'title'=> $r->title,
			'content'=> $r->content,
			'view'=> 0,
			'thumbnail'=>$fileName,
			'date'=> $r->date,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('event')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addevent')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['event'] = DB::table('tb_event')->where('event_id',$id)->first();

		return view ('page.event.update',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'content' => 'required',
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
			$file->move('gambar/event/', $fileName);
		}
		$user = Auth::user()->id;

		if($file){
			$simpan= EventModel::where('event_id',$id)->update([
				'user_id'=> $user,
				'title'=> $r->title,
				'content'=> $r->content,
				'thumbnail'=>$fileName,
				'date'=> $r->date,
				'updated_at'=> NOW()
			]);
		}else{
			$simpan= EventModel::where('event_id',$id)->update([
				'user_id'=> $user,
				'title'=> $r->title,
				'content'=> $r->content,
				'view'=> $r->view,
				'date'=> $r->date,
				'updated_at'=> NOW()
			]);
		}
		if($simpan == TRUE){
			return redirect()->route('event')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_event')->where('event_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}

	
}

