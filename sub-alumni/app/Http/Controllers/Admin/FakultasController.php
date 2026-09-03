<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fakultas;


class FakultasController extends Controller
{
	public function fakultas()
	{
		$fakultas = Fakultas::all();
		return view('app.pages.admin.fakultas.index', compact('fakultas'));
	}
	public function fakultas_create()
	{
		$fakultas = Fakultas::all();
		return view('app.pages.admin.fakultas.create', compact('fakultas'));
	}
	public function fakultas_store(Request $request)
	{
		$validated_data = $request->validate([
            'name' => ['required'],
            
        ]);

        Fakultas::create($validated_data);

        return redirect()->route('app.admin.fakultas.index')->with('success', "Berhasil menambahkan data!");
	}

	public function fakultas_detail(string $id)
	{
		$fakultas = Fakultas::where('id',$id)->first();
		return view('app.pages.admin.fakultas.update', compact( 'fakultas'));
	}

	public function fakultas_update(Request $request, $id)
	{
		$validated_data = $request->validate([
			'name'      => ['required'],
		]);

		Fakultas::where('id', $id)->update($validated_data);

		return redirect()->route('app.admin.fakultas.index')->with('success', "Berhasil mengubah data!");
	}

	public function fakultas_destroy($id)
	{
		Fakultas::where('id', $id)->delete();

		return redirect()->route('app.admin.fakultas.index')->with('success', "Berhasil menghapus data fakultas!");
	}       
}
