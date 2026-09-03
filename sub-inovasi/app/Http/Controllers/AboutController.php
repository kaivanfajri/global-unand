<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    private $About;

    public function __construct()
    {
        $this->middleware('auth');
        $this->About = new About();
    }
    public function index()
    {
        $data = [
            'abouts' => $this->About->TampilData(),
        ];
        return view('Admin.About.index', $data);
    }

    public function detail($id)
    {
        $data = [
            'abouts' => $this->About->DetailData($id),
        ];
        return view('Admin.About.detail', $data);
    }

    public function tambah()
    {
        return view('Admin.About.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'image' => 'required|mimes:jpg,jpeg,png|max:1024',
            'konten_1' => 'required',
            'benefit' => 'required',
            'benefit_1' => 'required',
            'benefit_2' => 'required',
            'benefit_3' => 'required',
            'konten_2' => 'required',
            'konten_3' => 'required',
        ], [
            'image.required' => 'Image Wajib Diisi !!',
            'konten_1.required' => 'Konten Wajib Diisi !!',
            'benefit.required' => 'Benefit Wajib Diisi !!',
            'benefit_1.required' => 'Benefit Wajib Diisi !!',
            'benefit_2.required' => 'Benefit Wajib Diisi !!',
            'benefit_3.required' => 'Benefit Wajib Diisi !!',
            'konten_2.required' => 'Konten Wajib Diisi !!',
            'konten_3.required' => 'Konten Wajib Diisi !!',
        ]);

        $file = Request()->image;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);

        $data = [
            'image' => $fileName,
            'konten_1' => Request()->konten_1,
            'benefit' => Request()->benefit,
            'benefit_1' => Request()->benefit_1,
            'benefit_2' => Request()->benefit_2,
            'benefit_3' => Request()->benefit_3,
            'konten_2' => Request()->konten_2,
            'konten_3' => Request()->konten_3,
        ];

        $this->About->TambahData($data);
        return redirect()->route('about')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'abouts' => $this->About->DetailData($id),
        ];
        return view('Admin.About.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'image' => 'mimes:jpg,jpeg,png|max:1024',
            'konten_1' => 'required',
            'benefit' => 'required',
            'benefit_1' => 'required',
            'benefit_2' => 'required',
            'benefit_3' => 'required',
            'konten_2' => 'required',
            'konten_3' => 'required',
        ], [
            'konten_1.required' => 'Konten Wajib Diisi !!',
            'benefit.required' => 'Benefit Wajib Diisi !!',
            'benefit_1.required' => 'Benefit Wajib Diisi !!',
            'benefit_2.required' => 'Benefit Wajib Diisi !!',
            'benefit_3.required' => 'Benefit Wajib Diisi !!',
            'konten_2.required' => 'Konten Wajib Diisi !!',
            'konten_3.required' => 'Konten Wajib Diisi !!',
        ]);

        if (Request()->image <> "") {
            $file = Request()->image;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'image' => $fileName,
                'konten_1' => Request()->konten_1,
                'benefit' => Request()->benefit,
                'benefit_1' => Request()->benefit_1,
                'benefit_2' => Request()->benefit_2,
                'benefit_3' => Request()->benefit_3,
                'konten_2' => Request()->konten_2,
                'konten_3' => Request()->konten_3,
            ];
            $this->About->EditData($id, $data);

        }else{
            $data = [
                'konten_1' => Request()->konten_1,
                'benefit' => Request()->benefit,
                'benefit_1' => Request()->benefit_1,
                'benefit_2' => Request()->benefit_2,
                'benefit_3' => Request()->benefit_3,
                'konten_2' => Request()->konten_2,
                'konten_3' => Request()->konten_3,
            ];
            $this->About->EditData($id, $data);
        }

        return redirect()->route('about')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $about = $this->About->DetailData($id);
        if ($about->image <> "") {
            unlink(public_path('assets/foto') . '/' . $about->image);
        }
        $this->About->HapusData($id);
        return redirect()->route('about')->with('pesan', 'Data Berhasil Dihapus');
    }
}
