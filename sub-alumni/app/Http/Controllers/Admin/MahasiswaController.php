<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AllMahasiswaExport;
use App\Exports\MahasiswaExport;
use App\Http\Controllers\Controller;
use App\Imports\MahasiswaImport;
use App\Models\Admin;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user->is_superadmin) {
            $admin = Admin::where('id', $user->admin_id)->first();
            return redirect()->route('app.admin.mahasiswa.filtered', "departement-" . $admin->fakultas);
        }

        return view('app.pages.admin.mahasiswa.index');
    }

    public function filtered($filter = false)
    {
        if ($filter) {
            $user = auth()->user();

            if (!$user->is_superadmin) {
                $admin = Admin::where('id', $user->admin_id)->first();
                $currentUrl = request()->url();
                $redirectUrl = route('app.admin.mahasiswa.filtered', "departement-" . $admin->fakultas);
                if ($currentUrl != $redirectUrl) {
                    return redirect()->to($redirectUrl);
                }
            }
            return view('app.pages.admin.mahasiswa.index', compact('filter'));
        } else {
            return redirect()->back();
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::where('id', $id)->first();
        $user = User::where('mahasiswa_id', $id)->first();
        $countries = DB::table('countries')->get();
        $cities = DB::table('cities')->get();

        return view('app.pages.admin.mahasiswa.edit', compact('mahasiswa', 'user', 'countries', 'cities'));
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
            'nama_lengkap'      => [''],
            'nim'               => ['unique:mahasiswas,nim,' . $id],
            'tgl_lahir'         => [''],
            'kota'              => [''],
            'negara'            => [''],
            // 'jenis_kelamin'     => [''],
            'alamat'            => [''],
            'hobi'              => [''],
            'fakultas'          => [''],
            'program_studi'     => [''],
            'tahun_masuk'       => [''],
            'tahun_lulus'       => [''],
            'telp'              => [''],
            'pekerjaan'         => [''],
            'jabatan'           => [''],
            'nama_perusahaan'   => [''],
            'telp_perusahaan'   => [''],
            'email_perusahaan'  => [''],
            'alamat_perusahaan' => [''],
            'foto'              => ['max:10000', 'image'],
            'ijazah'            => ['max:10000', 'mimes:pdf'],
            'verified'          => ['required'],
        ]);

        $mahasiswa = Mahasiswa::where('id', $id)->first();

        // Do upload foto and ijazah
        $foto = $request->file('foto');
        if ($foto) {
            $foto_filename = uniqid() . "_" . $foto->getClientOriginalName();
            $foto->move(public_path('upload'), $foto_filename);
            $validated_data['foto'] = $foto_filename;
            if (File::exists(public_path('upload/' . $mahasiswa->foto)))
                File::delete(public_path('upload/' . $mahasiswa->foto));
        } else {
            unset($validated_data['foto']);
        }

        $ijazah = $request->file('ijazah');
        if ($ijazah) {
            $ijazah_filename = uniqid() . "_" . $ijazah->getClientOriginalName();
            $ijazah->move(public_path('upload'), $ijazah_filename);
            $validated_data['ijazah'] = $ijazah_filename;
            if (File::exists(public_path('upload/' . $mahasiswa->ijazah)))
                File::delete(public_path('upload/' . $mahasiswa->ijazah));
        } else {
            unset($validated_data['ijazah']);
        }

        Mahasiswa::where('id', $id)->update($validated_data);

        return redirect()->back()->with('success', "Berhasil mengubah data!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::where('id', $id)->first();

        Mahasiswa::where('id', $user->mahasiswa_id)->delete();
        $user->delete();

        return redirect()->route('app.admin.mahasiswa.index')->with('success', "Berhasil menghapus data mahasiswa!");
    }

    /**
     * Import the excel.
     */
    public function import(Request $request)
    {
        if (!$request->hasFile('excel_file') || !$request->file('excel_file')->isValid()) {
            return redirect()->back()->with('error', 'Silakan pilih file Excel yang valid.');
        }

        $file = $request->file('excel_file');
        try {
            // Simpan file ke lokasi yang diketahui agar path tidak kosong di Windows
            $tempDir = storage_path('framework/cache/laravel-excel');
            if (!is_dir($tempDir)) mkdir($tempDir, 0755, true);
            $tempName = 'import_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($tempDir, $tempName);
            $fullPath = $tempDir . DIRECTORY_SEPARATOR . $tempName;

            $import = new MahasiswaImport;
            Excel::import($import, $fullPath);

            $successCount = $import->getSuccessCount();
            $errors = $import->getErrors();

            if (!empty($errors)) {
                return redirect()->back()
                    ->with('import_result', [
                        'success' => $successCount,
                        'errors' => $errors,
                    ]);
            }

            return redirect()->back()->with('success', "Berhasil import {$successCount} mahasiswa!");
        } catch (\Maatwebsite\Excel\Exceptions\NoTypeDetectedException $e) {
            return redirect()->back()->with('error', "Gagal import, pastikan format file sesuai! (Error: {$e->getMessage()})");
        } catch (\Throwable $e) {
            $trace = $e->getFile() . ':' . $e->getLine();
            return redirect()->back()->with('error', "Gagal import! (Error: {$e->getMessage()}) [Source: {$trace}]");
        }
    }

    /**
     * Export mahasiswa data to Excel or Print view
     * Uses hybrid filtering for fakultas field to prevent data loss
     * 
     * @param Request $request
     * @return mixed
     */
    public function export(Request $request)
    {
        $isPrint = $request->type == "excel";
        
        if ($isPrint) {
            return new MahasiswaExport($request->filter, $request->value);
        }

        // Build query with smart filtering (same logic as MahasiswaExport)
        $mahasiswas = Mahasiswa::where(function ($query) use ($request) {
            foreach ($request->filter as $index => $filter) {
                $value = $request->value[$index];
                
                if ($filter === 'fakultas') {
                    if ($value === '__TANPA_FAKULTAS__') {
                        $query->where(function($q) {
                            $q->whereNull('fakultas')
                              ->orWhere('fakultas', '')
                              ->orWhereRaw('TRIM(fakultas) = ""');
                        });
                    } else {
                        $query->where(function($q) use ($value) {
                            $q->where('fakultas', '=', $value)
                              ->orWhere('fakultas', '=', "Fakultas {$value}");
                        });
                    }
                } else {
                    $query->where($filter, '=', $value);
                }
            }
        })->get();

        return view('app.pages.admin.mahasiswa.export', [
            'mahasiswas' => $mahasiswas,
            'print' => $isPrint
        ]);
    }

    public function download()
    {
        return Excel::download(new AllMahasiswaExport, 'mahasiswa.xlsx');

    }
}
