<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\FaqModel;
use Illuminate\Support\Facades\DB;

class FaqController extends Controller
{
	public function index(){
		$data['faq']= DB::table('tb_faq') ->get();
		return view('page.faq.index',$data); 
	}

	public function indexhome(){
		$data['faq_eng']= DB::table('tb_faq') 
		->where('lang','eng')->get();
		$data['faq_id']= DB::table('tb_faq') 
		->where('lang','id')->get();
		return view('landing_page.faq',$data); 
	}

	public function input(){
		$data['faq']= DB::table('tb_faq') ->get();
		return view ('page.faq.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'pertanyaan' => 'required',
			'jawaban' => 'required',
			'lang' => 'required',
			
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$simpan= FaqModel::insert([
			'pertanyaan'=> $r->pertanyaan,
			'jawaban'=> $r->jawaban,
			'lang'=> $r->lang,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('faq')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addfaq')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['faq'] = DB::table('tb_faq')->where('faq_id',$id)->first();

		return view ('page.faq.update',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'pertanyaan' => 'required',
			'jawaban' => 'required',
			'lang' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->bakc()
			->withErrors($validator)
			->withInput();
		}

		$simpan= FaqModel::where('faq_id',$id)->update([
			'pertanyaan'=> $r->pertanyaan,
			'jawaban'=> $r->jawaban,
			'lang'=> $r->lang,
            'updated_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('faq')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_faq')->where('faq_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
}

