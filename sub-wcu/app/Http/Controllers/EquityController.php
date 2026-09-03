<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\VisitingModel;
use Illuminate\Support\Facades\DB;  
use Illuminate\Support\Facades\Auth;

class EquityController extends Controller
{
	public function index(){
		$data['equity']= DB::table('tb_visiting') 
		->get();
		return view('page.equity.index',$data); 
	}
	public function input(){
		$data['equity']= DB::table('tb_visiting') ->get();
		return view ('page.equity.add',$data);
	}

	public function simpan(Request $r){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'content' => 'required',
			
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

    	$names = $r->names;
		$files= $r->file('files');
    	$filenames = [];
    	
    
		if($files){
       		foreach ($files as $i => $file){
			$fileName = uniqid() . "_" . $file->getClientOriginalName();
			$file->move('file/equity/', $fileName);
            
            $filenames[] = [
            	"filename" => $fileName,
            	"title" => $names[$i]
            ];
            }
        	
		}
		

		$simpan= VisitingModel::insert([
			'title'=> $r->title,
			'content'=> $r->content,
			'file'=>json_encode($filenames) ,
            'created_at'=> NOW()

		]);

		if($simpan == TRUE){
			return redirect()->route('equity')-> with('success','Data Berhasil Disimpan');
		}else{
			return redirect()->route('addequity')-> with('error','Data Gagal Disimpan');

		}
	}



	public function edit($id){
		$data['equity'] = DB::table('tb_visiting')->where('visiting_id',$id)->first();

		return view ('page.equity.update',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'title' => 'required',
			'content' => 'required',
		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

    	$names = $r->names;
		$files= $r->file('files');
    	$filenames = [];
    	
    
		if($files){
       		foreach ($files as $file){
			$fileName = uniqid() . "_" . $file->getClientOriginalName();
			$file->move('file/equity/', $fileName);
            
             $filenames[] = [
            	"filename" => $fileName,
            	"title" => $names[$i]
            ];
            
            }
        	
		}

		if($files){
		$simpan= VisitingModel::where('visiting_id',$id)->update([
			'title'=> $r->title,
			'content'=> $r->content,
			'file'=>json_encode($filenames) ,
            'updated_at'=> NOW()
		]);			

		}else{
		$simpan= VisitingModel::where('visiting_id',$id)->update([
			'title'=> $r->title,
			'content'=> $r->content,
			'updated_at'=> NOW()
		]);
		}

		if($simpan == TRUE){
			return redirect()->route('equity')-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}


	public function hapus($id){
		$hapus = DB::table('tb_visiting')->where('visiting_id',$id)->delete();
		if ($hapus==TRUE){
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		}else{
			return response()->json('error','Data Gagal Dihapus');
		}

	}

	}
