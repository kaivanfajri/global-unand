<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\SettingModel;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
   public function edit($id){
		$data['setting'] = DB::table('tb_setting')->where('setting_id',$id)->first();

		return view ('page.setting.index',$data);

	}
	public function update(Request $r,$id){
		$validator = Validator::make($r->all(),[
			'alamat' => 'required',
			'map' => 'required',
			'phone' => 'required',
			'email' => 'required',
			'intagram' => 'required',
			'facebook' => 'required',
			'whatsapp' => 'required',
			'youtube' => 'required',


		]);

		if ($validator->fails()){
			return redirect()->back()
			->withErrors($validator)
			->withInput();
		}

        // Simpan file logo jika ada
        $fileName = $r->hasFile('logo') ? $r->file('logo')->getClientOriginalName() : null;
        if ($fileName) {
            $r->file('logo')->move(public_path('images'), $fileName);
        }

        // Simpan file logo2 jika ada
        $fileName2 = $r->hasFile('logo2') ? $r->file('logo2')->getClientOriginalName() : null;
        if ($fileName2) {
            $r->file('logo2')->move(public_path('images'), $fileName2);
        }


        $updateData = [
			'alamat'=> $r->alamat,
			'map'=> $r->map,
			'phone'=> $r->phone,
			'email'=> $r->email,
			'intagram'=> $r->intagram,
			'facebook'=> $r->facebook,
			'whatsapp'=> $r->whatsapp,
			'youtube'=> $r->youtube,
            'updated_at'=> NOW()

		];

        if ($fileName) {
            $updateData['logo'] = $fileName;
        }

        if ($fileName2) {
            $updateData['logo2'] = $fileName2;
        }

        $simpan = SettingModel::where('setting_id', $id)->update($updateData);

		if($simpan == TRUE){
			return redirect()->back()-> with('success','Data Berhasil Update');
		}else{
			return redirect()->back()-> with('error','Data Gagal Update');

		}
	}
}
