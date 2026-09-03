<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class ConfigController extends Controller
{
    public function edit()
    {
        $data['config'] = Configuration::first();
        $data['berita'] = News::all();
        return view('app.pages.admin.config.edit', $data);
    }

    public function update(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'logo'              => ['image'],
            'logo2'             => ['image'],
            "is_maintenance"    => ['required'],
            "pinned_news_id"    => [],
            "view_telp"         => ['required'],
            "url_telp"          => ['required'],
            "view_website"      => ['required'],
            "url_website"       => ['required'],
            "view_alamat"       => ['required'],
            "url_alamat"        => ['required'],
            "url_facebook"      => ['required'],
            "url_instagram"     => ['required'],
            "url_twitter"       => ['required'],
            "url_whatsapp"      => ['required'],
            "embed_map"         => ['required'],
        ]);

        // Ambil konfigurasi yang ada berdasarkan ID
        $config = Configuration::where('id', 1)->first();

        // Cek jika file logo diunggah
        if ($file = $request->file('logo')) {
            // Generate unique filename
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();

            // Move file to the upload directory
            $file->move(public_path('upload'), $file_filename);

            // Update the validated data array with the new filename
            $validatedData['logo'] = $file_filename;

            // Check if the old file exists and delete it
            if (File::exists(public_path('upload/' . $config->logo))) {
                File::delete(public_path('upload/' . $config->logo));
            }
        }

        // Cek jika file logo2 diunggah
        if ($file2 = $request->file('logo2')) {
            // Generate unique filename for logo2
            $file2_filename = uniqid() . "_" . $file2->getClientOriginalName();

            // Move file to the upload directory
            $file2->move(public_path('upload'), $file2_filename);

            // Update the validated data array with the new filename for logo2
            $validatedData['logo2'] = $file2_filename;

            // Check if the old file exists and delete it
            if (File::exists(public_path('upload/' . $config->logo2))) {
                File::delete(public_path('upload/' . $config->logo2));
            }
        }

        // Update konfigurasi dengan data yang telah divalidasi dan diperbarui
        Configuration::where('id', 1)->update($validatedData);

        return redirect()->back()->with('success', "Berhasil mengubah data");

    }
}
