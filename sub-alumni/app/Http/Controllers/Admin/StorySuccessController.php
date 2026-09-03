<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StorySuccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class StorySuccessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $berita = StorySuccess::all();
        return view('app.pages.admin.storysuccess.index', compact('berita'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.pages.admin.storysuccess.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated_data = $request->validate([
            'tanggal_publish' => ['required'],
            'judul'           => ['required'],
            'penulis'         => ['required'],
            'konten'          => ['required'],
            'image'           => ['required', 'image'],
        ]);

        if ($file = $request->file('image')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload'), $file_filename);
            $validated_data['image'] = $file_filename;
        }
        $validated_data['slug'] = Str::of($validated_data['judul'])->slug('-');
        StorySuccess::create($validated_data);

        return redirect()->route('app.admin.storysuccess.index')->with('success', "Berhasil menambahkan data!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $berita = StorySuccess::where('id', $id)->first();
        return view('app.pages.admin.storysuccess.edit', compact('berita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated_data = $request->validate([
            'tanggal_publish' => ['required'],
            'judul'           => ['required'],
            'penulis'         => ['required'],
            'konten'          => ['required'],
            'image'           => ['image'],
        ]);

        $news = StorySuccess::where('id', $id)->first();

        if ($file = $request->file('image')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload'), $file_filename);
            $validated_data['image'] = $file_filename;
            if (File::exists(public_path('upload/' . $news->foto)))
                File::delete(public_path('upload/' . $news->foto));
        }

        $validated_data['slug'] = Str::of($validated_data['judul'])->slug('-');
        StorySuccess::where('id', $id)->update($validated_data);

        return redirect()->route('app.admin.storysuccess.show', $id)->with('success', "Berhasil menambahkan data!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        StorySuccess::where('id', $id)->delete();

        return redirect()->route('app.admin.storysuccess.index')->with('success', "Berhasil menghapus data berita!");
    }
}
