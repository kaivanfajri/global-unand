<?php

namespace App\Http\Controllers;

use App\Exports\MahasiswaExport;
use App\Imports\MahasiswaImport;
use App\Models\Admin;
use App\Models\Fakultas;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\LaravelIgnition\Support\Composer\FakeComposer;

class AppAdminController extends Controller
{
    public function berita()
    {
        return view('app.pages.admin.berita');
    }

    public function user_update(Request $request, $id)
    {
        $validated_data = $request->validate([
            'email'             => ['required', 'unique:users,email,' . $id],
            'username'          => ['required', 'unique:users,username,' . $id],
        ]);

        if (isset($request->password)) {
            if ($request->password != $request->repassword)
                return redirect()->back()->withErrors([
                    'password' => "Password did not match with Confirm Password!"
                ]);

            if (strlen($request->password) < 8)
                return redirect()->back()->withErrors([
                    'password' => "The password field must be at least 8 characters."
                ]);

            $validated_data['password'] = Hash::make($request->password);
        }

        $user = User::where('id', $id)->first();
    	$detail = ($user->admin_id)
        	? Admin::where('id', $user->admin_id)
            : Mahasiswa::where('id', $user->mahasiswa_id);
    	
        $user->update($validated_data);
    	$detail->update([
        	'email' => $validated_data['email']
        ]);

        return redirect()->back()->with('success', "Berhasil mengubah data!");
    }
}
