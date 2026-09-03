<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Models\News;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $data['config'] = Configuration::first();
        return view('app.pages.admin.profile.edit', $data);
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            "profile"    => ['required'],
        ]);

        Configuration::where('id', 1)->update($validatedData);

        return redirect()->back()->with('success', "Berhasil mengubah data");
    }
}
