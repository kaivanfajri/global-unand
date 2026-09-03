<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogoMitraController extends Controller
{
  public function indexLogo()
  {
    $dataWithoutImages = DB::table('tb_mitra')
      ->whereNull('logo')
      ->orWhere('logo', '')
      ->get();

    return view('logo', compact('dataWithoutImages'));
  }

  public function updateLogo(Request $request)
  {
    $request->validate([
      'id' => 'required|exists:tb_mitra,id',
      'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
      $image = $request->file('image');
      $imageName = time() . '.' . $image->getClientOriginalExtension();
      $image->move('gambar/mitra/logo', $imageName);

      DB::table('tb_mitra')
        ->where('id', $request->id)
        ->update(['logo' => $imageName]);
    }

    return redirect()->route('indexLogo');
  }
}
