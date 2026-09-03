<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\VisitingModel;
use App\Models\DocumentModel;
use Illuminate\Support\Facades\DB; 

class VisitingController extends Controller
{

	public function edit($id){
		$data['visiting'] = DB::table('tb_visiting')->where('visiting_id',$id)->first();

		return view ('page.visiting.index',$data);

	}
	public function indexhome($id){
		$data['visiting'] = DB::table('tb_visiting')->where('visiting_id',$id)->first();

		return view ('landing_page.visiting',$data);
	}
	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'name' => 'required',
			'pengajuan' => 'required|mimes:jpg,pdf',
			'peringkat' => 'required|mimes:jpg,pdf',
			'proposal' => 'required|mimes:jpg,pdf',
			'cv' => 'required|mimes:jpg,pdf'
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

		$file_pengajuan = $r->file('pengajuan');
		$pengajuan = $file_pengajuan->getClientOriginalName();
		$file_pengajuan->move('document/'.$r->name, $pengajuan);

		$file_peringkat = $r->file('peringkat');
		$peringkat = $file_peringkat->getClientOriginalName();
		$file_peringkat->move('document/'.$r->name, $peringkat);

		$file_proposal = $r->file('proposal');
		$proposal = $file_proposal->getClientOriginalName();
		$file_proposal->move('document/'.$r->name, $proposal);

		$file_cv = $r->file('cv');
		$cv = $file_cv->getClientOriginalName();
		$file_cv->move('document/'.$r->name, $cv);

		$simpan= DocumentModel::insert([
			'name'=> $r->name,
			'pengajuan'=>$pengajuan,
			'peringkat'=>$peringkat,
			'proposal'=>$proposal,
			'cv'=>$cv,
			'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('visiting')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('visiting')-> with('error','Data Gagal Disimpan');

		}
	}
	public function document(){
		$data['document'] = DB::table('tb_document')->get();

		return view ('page.visiting.document',$data);
	}
	public function hapus($id){
		$hapus = DB::table('tb_document')->where('document_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'content' => 'required',
		]);

		$simpan= VisitingModel::where('visiting_id',$id)->update([
			'title'=> $r->title,
			'content'=> $r->content,
			'updated_at'=> NOW()

		]);

			if($simpan == TRUE){
				return redirect()->route('visiting/1')-> with('success','Data Berhasil Update');
			}else{
				return redirect()->back()-> with('error','Data Gagal Update');

			}
		}

	}