<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class SettingController extends Controller
{
    private $Setting;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Setting = new Setting();
    }
    public function index()
    {
        $data = [
            'settings' => $this->Setting->TampilData(),
        ];
        return view('Admin.Setting.index', $data);
    }

    public function tambah()
    {
        return view('Admin.Setting.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'alamat' => 'required',
            'maps' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'instagram' => 'required',
            'facebook' => 'required',
            'whatsapp' => 'required',
            'youtube' => 'required',
        ], [
            'alamat.required' => 'Alamat Wajib Diisi !!',
            'maps.unique' => 'Maps Wajib Diisi !!',
            'phone.unique' => 'No Telp Wajib Diisi !!',
            'email.unique' => 'Email Wajib Diisi !!',
            'instagram.unique' => 'Instagram Wajib Diisi !!',
            'facebook.unique' => 'Facebook Wajib Diisi !!',
            'whatsapp.unique' => 'Whatshapp Wajib Diisi !!',
            'youtube.unique' => 'Youtube Wajib Diisi !!',
        ]);

        $data = [
            'alamat' => Request()->alamat,
            'maps' => Request()->maps,
            'phone' => Request()->phone,
            'email' => Request()->email,
            'instagram' => Request()->instagram,
            'facebook' => Request()->facebook,
            'whatsapp' => Request()->whatsapp,
            'youtube' => Request()->youtube,
        ];

        $this->Setting->TambahData($data);
        return redirect()->route('setting')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'settings' => $this->Setting->DetailData($id),
        ];
        return view('Admin.Setting.edit', $data);

    }

    public function update(Request $r, $id)
    {
       // Validasi input
       $validator = Validator::make($r->all(), [
            'alamat' => 'required',
            'maps' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'instagram' => 'required',
            'facebook' => 'required',
            'whatsapp' => 'required',
            'youtube' => 'required',
            'logo' => 'nullable|image',
            'logo2' => 'nullable|image',
        ], [
            'alamat.required' => 'Alamat Wajib Diisi !!',
            'maps.unique' => 'Maps Wajib Diisi !!',
            'phone.unique' => 'No Telp Wajib Diisi !!',
            'email.unique' => 'Email Wajib Diisi !!',
            'instagram.unique' => 'Instagram Wajib Diisi !!',
            'facebook.unique' => 'Facebook Wajib Diisi !!',
            'whatsapp.unique' => 'Whatshapp Wajib Diisi !!',
            'youtube.unique' => 'Youtube Wajib Diisi !!',
            'logo.image' => 'File logo harus berupa gambar',
            'logo2.image' => 'File logo2 harus berupa gambar',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Simpan file logo jika ada
        $fileName = $r->hasFile('logo') ? $r->file('logo')->getClientOriginalName() : null;
        if ($fileName) {
            $r->file('logo')->move(public_path('images'), $fileName);
        }

        // Simpan file logo2 jika ada
        $fileName2 = $r->hasFile('logo2') ? $r->file('logo2')->getClientOriginalName() : null;
        if ($fileName2) {
            $r->file('logo2')->move(public_path('images'), $fileName2);
        }

        // Update record
        $updateData = [
            'alamat' => $r->alamat,
            'maps' => $r->maps,
            'phone' => $r->phone,
            'email' => $r->email,
            'instagram' => $r->instagram,
            'facebook' => $r->facebook,
            'whatsapp' => $r->whatsapp,
            'youtube' => $r->youtube,
        ];

        if ($fileName) {
            $updateData['logo'] = $fileName;
        }

        if ($fileName2) {
            $updateData['logo2'] = $fileName2;
        }

        $simpan = DB::table('settings')->where('id', $id)->update($updateData);

        if ($simpan) {
            return redirect()->route('setting')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }

    public function delete($id)
    {
        $this->Setting->HapusData($id);
        return redirect()->route('setting')->with('pesan', 'Data Berhasil Dihapus');
    }
}
