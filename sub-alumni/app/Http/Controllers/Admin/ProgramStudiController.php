<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Models\ProgramStudi;
use App\Models\Fakultas;

class ProgramStudiController extends Controller
{
	public function programstudi()
	{
        $user = auth()->user();
        if (!$user->is_superadmin) {
            $admin = Admin::where('id', $user->admin_id)->first();
            $programstudi = ProgramStudi::with('fakultas')
                ->get();

            $programstudi = $programstudi->filter(function($item) use ($admin) {
                return $item->fakultas->name == $admin->fakultas;
            });
        } else {
            $programstudi = ProgramStudi::with('fakultas')->get();
        }
		return view('app.pages.admin.programstudi.index', compact('programstudi'));
	}
	public function programstudi_create()
	{
		$fakultas = Fakultas::all();
		$programstudi = ProgramStudi::all();
		return view('app.pages.admin.programstudi.create', compact('programstudi','fakultas'));
	}
	public function programstudi_store(Request $request)
	{
		$validated_data = $request->validate([
            'name' => ['required'],
            'fakultas_id' => ['required']
        ]);
        ProgramStudi::create($validated_data);

        return redirect()->route('app.admin.programstudi.index')->with('success', "Berhasil menambahkan data!");
	}

	public function programstudi_detail(string $id)
	{
		$fakultas = Fakultas::all();
		$programstudi = ProgramStudi::where('id',$id)->first();
		return view('app.pages.admin.programstudi.update', compact( 'programstudi','fakultas'));
	}

	public function programstudi_update(Request $request, $id)
	{
		$validated_data = $request->validate([
			'name'      => ['required'],
        	'fakultas_id'      => ['required'],
		]);

		programstudi::where('id', $id)->update($validated_data);

		return redirect()->route('app.admin.programstudi.index')->with('success', "Berhasil mengubah data!");
	}

	public function programstudi_destroy($id)
	{
		ProgramStudi::where('id', $id)->delete();

		return redirect()->route('app.admin.programstudi.index')->with('success', "Berhasil menghapus data programstudi!");
	}
}
