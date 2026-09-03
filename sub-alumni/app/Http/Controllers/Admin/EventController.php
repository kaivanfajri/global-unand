<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event = Event::orderBy('tanggal_dilaksanakan', 'desc')->get();
        return view('app.pages.admin.event.index', compact('event'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.pages.admin.event.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated_data = $request->validate([
            'tanggal_dilaksanakan'  => ['required'],
            'judul'                 => ['required'],
            'pelaksana'             => ['required'],
            'deskripsi'             => ['required'],
            'konten'                => ['required'],
            'thumbnail'             => ['required', 'image'],
        ]);

        if ($file = $request->file('thumbnail')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload'), $file_filename);
            $validated_data['thumbnail'] = $file_filename;
        }
        $validated_data['slug'] = Str::of($validated_data['judul'])->slug('-');
        Event::create($validated_data);

        return redirect()->route('app.admin.event.index')->with('success', "Berhasil menambahkan data!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::where('id', $id)->first();
        return view('app.pages.admin.event.edit', compact('event'));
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
            'tanggal_dilaksanakan'  => ['required'],
            'judul'                 => ['required'],
            'pelaksana'             => ['required'],
            'deskripsi'             => ['required'],
            'konten'                => ['required'],
            'thumbnail'             => ['image'],
        ]);

        $news = Event::where('id', $id)->first();

        if ($file = $request->file('thumbnail')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload'), $file_filename);
            $validated_data['thumbnail'] = $file_filename;
            if (File::exists(public_path('upload/' . $news->foto)))
                File::delete(public_path('upload/' . $news->foto));
        }

        $validated_data['slug'] = Str::of($validated_data['judul'])->slug('-');
        Event::where('id', $id)->update($validated_data);

        return redirect()->route('app.admin.event.show', $id)->with('success', "Berhasil menambahkan data!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Event::where('id', $id)->delete();

        return redirect()->route('app.admin.event.index')->with('success', "Berhasil menghapus data!");
    }
}
