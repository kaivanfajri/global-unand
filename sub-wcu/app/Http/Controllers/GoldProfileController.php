<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\GoldProfileModel;
use App\Models\GalleryEGPModel;
use Illuminate\Support\Facades\DB; 

class GoldProfileController extends Controller
{
	public function indexhome(){
		$data['egp'] = DB::table('tb_gold_profile')->first();
		$data['gallery'] = DB::table('tb_gallery')->get();

		return view ('landing_page.egp',$data);
	}

    public function edit($id){
		$data['egp'] = DB::table('tb_gold_profile')->where('gold_profile_id',$id)->first();
		$data['gallery'] = DB::table('tb_gallery')->get();

		return view ('page.egp.index',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'social_media' => 'required',
			'description' => 'required',
			'contact_detail' => 'required',
		]);

		$file = $r->file('gallery');
		if($file){
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/egp/', $fileName);
		}
		
		if($file){
		$simpanGallery = GalleryEGPModel::insert([
				'file' => $fileName
			]);
		$simpan= GoldProfileModel::where('gold_profile_id',$id)->update([
			'social_media'=> $r->social_media,
			'description'=> $r->description,
			'contact_detail'=> $r->contact_detail,
			'updated_at'=> NOW()

		]);
		}else{
			$simpan= GoldProfileModel::where('gold_profile_id',$id)->update([
			'social_media'=> $r->social_media,
			'description'=> $r->description,
			'contact_detail'=> $r->contact_detail,
			'updated_at'=> NOW()

		]);
		}
			if($simpan == TRUE){
				return redirect()->route('egp',1)-> with('success','Data Berhasil Update');
			}else{
				return redirect()->back()-> with('error','Data Gagal Update');

			}
	}

	public function hapus($id){
		$hapus = DB::table('tb_gallery')->where('gallery_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}

}
