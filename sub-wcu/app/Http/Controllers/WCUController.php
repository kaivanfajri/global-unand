<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\WCUModel;
use Illuminate\Support\Facades\DB; 

class WCUController extends Controller
{

	public function edit($id){
		$data['wcu'] = DB::table('tb_wcu')->where('wcu_id',$id)->first();

		return view ('page.wcu.index',$data);

	}

	public function indexhome(){
		$data['wcu'] = DB::table('tb_wcu')->first();

		return view ('landing_page.wcu',$data);
	}

	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'section_1' => 'required',
			'section_2' => 'required',
			'section_3' => 'required',
		]);

		$file = $r->file('thumbnail');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/wcu/', $fileName);
		}
		
		if($file){
		$simpan= WCUModel::where('wcu_id',$id)->update([
			'section_1'=> $r->section_1,
			'section_2'=> $r->section_2,
			'section_3'=> $r->section_3,
			'thumbnail'=>$fileName ,
			'updated_at'=> NOW()

		]);
		}else{
			$simpan= WCUModel::where('wcu_id',$id)->update([
			'section_1'=> $r->section_1,
			'section_2'=> $r->section_2,
			'section_3'=> $r->section_3,
			'updated_at'=> NOW()

		]);
		}
			if($simpan == TRUE){
				return redirect()->route('wcu/1')-> with('success','Data Berhasil Update');
			}else{
				return redirect()->back()-> with('error','Data Gagal Update');

			}
		}

	}
