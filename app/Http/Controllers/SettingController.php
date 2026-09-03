<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    private $Setting;
    public function __construct()
    {
        $this->Setting = new Setting();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'setting' => $this->Setting->tampildata()
        ];
        return view('admin.setting.setting', $data);
    }

    public function show($id)
    {
        $data = [
            'setting' => $this->Setting->ShowData($id)
        ];
        return view('admin.setting.show', $data);
    }

    public function tambah()
    {
        return view('admin.setting.create');
    }
    public function insert()
    {
        Request()->validate([
            'alamat' => 'required',
            'map' => 'required',
            'phone' => 'required',
            'email' => 'required',
            // 'instagram' => 'required',
            // 'facebok' => 'required',
            'whatsapp' => 'required',
            // 'youtube' => 'required',
            'logo' => 'required|image',
        ], [
            'alamat.required' => 'Alamat Wajib Diisi !!',
            'map.required' => 'Map Wajib Diisi !!',
            'phone.required' => 'Phone Wajib Diisi !!',
            'email.required' => 'Email Wajib Diisi !!',
            // 'instagram.required' => 'Instagram Wajib Diisi !!',
            // 'facebook.required' => 'Facebook Wajib Diisi !!',
            'whatsapp.required' => 'Whatsapp Wajib Diisi !!',
            'logo.required' => 'Logo Wajib diisi',
            // 'youtube.required' => 'Youtube Wajib Diisi !!',

        ]);

        $data = [
            'alamat' => Request()->alamat,
            'map' => Request()->map,
            'phone' => Request()->phone,
            'email' => Request()->email,
            'instagram' => Request()->instagram,
            'facebook' => Request()->facebook,
            'whatsapp' => Request()->whatsapp,
            'youtube' => Request()->youtube,
        ];

        $this->Setting->AddData($data);
        return redirect()->route('setting')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Setting->ShowData($id)) {
            abort('404');
        }
        $data = [
            'setting' => $this->Setting->ShowData($id)
        ];
        return view('admin.setting.update', $data);
    }

    public function update(Request $r, $id)
    {
        // Validasi input
        $validator = Validator::make($r->all(), [
            'alamat' => 'required',
            'map' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'logo' => 'nullable|image',
            'logo2' => 'nullable|image',
        ], [
            'alamat.required' => 'Alamat Wajib Diisi !!',
            'map.required' => 'Map Wajib Diisi !!',
            'phone.required' => 'Phone Wajib Diisi !!',
            'email.required' => 'Email Wajib Diisi !!',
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
            'map' => $r->map,
            'phone' => $r->phone,
            'email' => $r->email,
            'instagram' => $r->instagram,
            'facebook' => $r->facebook,
            'whatsapp' => $r->whatsapp,
            'youtube' => $r->youtube,
            'updated_at' => now(),
        ];

        if ($fileName) {
            $updateData['logo'] = $fileName;
        }

        if ($fileName2) {
            $updateData['logo2'] = $fileName2;
        }

        $simpan = Setting::where('id', $id)->update($updateData);

        if ($simpan) {
            return redirect()->route('setting')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }



        // $data = [
        //     'alamat' => Request()->alamat,
        //     'map' => Request()->map,
        //     'phone' => Request()->phone,
        //     'email' => Request()->email,
        //     'instagram' => Request()->instagram,
        //     'facebook' => Request()->facebook,
        //     'whatsapp' => Request()->whatsapp,
        //     'youtube' => Request()->youtube,
        // ];

        // $this->Setting->EditData($id, $data);
        // return redirect()->route('setting')->with('pesanedit', 'Data Berhasil Di Edit');


    public function hapus($id)
    {
        $this->Setting->DeleteData($id);
        return redirect()->route('setting')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
