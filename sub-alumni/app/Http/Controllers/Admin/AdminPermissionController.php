<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPermissionController extends Controller
{
    public function edit()
    {
        $data['permissions'] = DB::table('admin_permissions')->get();
        return view('app.pages.admin.adminpermission.edit', $data);
    }

    public function update(Request $request)
    {
        $data = $request->all();

        // Matikan semua izin
        DB::table('admin_permissions')->update([
            'enabled' => 0
        ]);

        // Hapus _token dan _method dari $data
        unset($data['_token']);
        unset($data['_method']);

        // Izinkan yang hanya dibutuhkan
        foreach ($data as $key => $value) {
            DB::table('admin_permissions')->where('id', $key)->update(['enabled' => 1]);
        }

        return redirect()->back()->with('success', "Berhasil mengubah data");
    }
}
