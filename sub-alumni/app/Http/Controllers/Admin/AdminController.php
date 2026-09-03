<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Fakultas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Admin::with('user')->get();
        return view('app.pages.admin.admin.index', compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fakultas = Fakultas::all();
        return view('app.pages.admin.admin.create', compact('fakultas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated_data = $request->validate([
            'jenis_kelamin' => ['required'],
            'foto'          => ['image'],
            'nama_lengkap'  => ['required'],
            'telp'          => ['required'],
            'email'         => ['required', 'unique:users'],
            'fakultas'      => ['required'],
            'username'      => ['required', 'unique:users'],
            'password'      => ['required'],
            'repassword'    => ['required'],
        ]);

        $foto = $request->file('foto');
        if ($foto) {
            $foto_filename = uniqid() . "_" . $foto->getClientOriginalName();
            $foto->move(public_path('upload'), $foto_filename);
            $validated_data['foto'] = $foto_filename;
        } else {
            $validated_data['foto'] = null;
        }

        $x = Admin::create($validated_data);

        $validated_data['roles'] = "admin";
        $validated_data['admin_id'] = $x->id;
        User::create($validated_data);

        return redirect()->route('app.admin.admin.index')->with('success', "Berhasil menambahkan data!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $fakultas = Fakultas::all();
        $admin = Admin::where('id', $id)->first();
        $user = User::where('admin_id', $admin->id)->first();
        return view('app.pages.admin.admin.edit', compact('admin', 'user', 'fakultas'));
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
        // Validasi data
        $validated_data = $request->validate([
            'nama_lengkap'  => ['required'],
            'jenis_kelamin' => ['required'],
            'telp'          => ['required'],
            'fakultas'      => ['required'],
            'foto'          => ['image'],
        ]);

        // Ambil data admin
    	$user = User::where('id', $id)->first();
        $admin = Admin::where('id', $user->admin_id)->first();

        // Check apakah ada foto baru yang diupload
        $foto = $request->file('foto');
        if ($foto) {
            $foto_filename = uniqid() . "_" . $foto->getClientOriginalName();
            $foto->move(public_path('upload'), $foto_filename);
            $validated_data['foto'] = $foto_filename;
            if (File::exists(public_path('upload/' . $admin->foto)))
                File::delete(public_path('upload/' . $admin->foto));
        } else {
            unset($validated_data['foto']);
        }

        // Update data database
        $admin->update($validated_data);

        // Kembali ke halaman edit
        return redirect()->back()->with('success', "Berhasil mengubah data!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::where('id', $id)->first();
        $admin = Admin::where('id', $user->admin_id)->first();

        // Hapus foto
        if (File::exists(public_path('upload/' . $admin->foto)))
            File::delete(public_path('upload/' . $admin->foto));

        $admin->delete();
        $user->delete();

        return redirect()->route('app.admin.admin.index')->with('success', "Berhasil menghapus data admin!");
    }
}
