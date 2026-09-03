<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Struktur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class StrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $struktur = Struktur::all();
        return view('app.pages.admin.struktur.index', compact('struktur'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.pages.admin.struktur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated_data = $request->validate([
            'nama'     => ['required'],
            'jabatan'  => ['required'],
            'foto'     => ['required', 'image'],
        ]);

        if ($file = $request->file('foto')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload'), $file_filename);
            $validated_data['foto'] = $file_filename;
        }
        Struktur::create($validated_data);

        return redirect()->route('app.admin.struktur.index')->with('success', "Berhasil menambahkan data!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $struktur = Struktur::where('id', $id)->first();
        return view('app.pages.admin.struktur.edit', compact('struktur'));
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
            'nama'     => ['required'],
            'jabatan'  => ['required'],
            'foto'     => ['image'],
        ]);

        $news = Struktur::where('id', $id)->first();

        if ($file = $request->file('foto')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload'), $file_filename);
            $validated_data['foto'] = $file_filename;
            if (File::exists(public_path('upload/' . $news->foto)))
                File::delete(public_path('upload/' . $news->foto));
        }

        Struktur::where('id', $id)->update($validated_data);

        return redirect()->route('app.admin.struktur.show', $id)->with('success', "Berhasil menambahkan data!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Struktur::where('id', $id)->delete();

        return redirect()->route('app.admin.struktur.index')->with('success', "Berhasil menghapus data struktur!");
    }
}
