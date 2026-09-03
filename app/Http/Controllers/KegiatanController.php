<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    private $Kegiatan;
    public function __construct()
    {
        $this->Kegiatan = new Kegiatan();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'kegiatan' => $this->Kegiatan->tampildata()
        ];
        return view('admin.kegiatan.kegiatan', $data);
    }

    public function show($id)
    {
        $data = [
            'kegiatan' => $this->Kegiatan->ShowData($id)
        ];
        return view('admin.kegiatan.show', $data);
    }

    public function tambah()
    {
        return view('admin.kegiatan.create');
    }
    public function insert()
    {
        Request()->validate([
            'judul' => 'required',
            'tanggal' => 'required',
            'konten' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:3024',
        ], [
            'judul.required' => 'Judul Kegiatan Wajib Diisi !!',
            'tanggal.required' => 'Tanggal Kegiatan Wajib Diisi !!',
            'konten.required' => 'Isi kegiatan Wajib Diisi !!',
            'thumbnail.required' => 'Thumbnail Wajib Diisi !!',
            'thumbnail.mimes' => 'Thumbnail Dalam Format JPG, JPEG, PNG !!',
        ]);

        $file = Request()->thumbnail;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('thumbnail'), $fileName);

        $input = request()->link;
        $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
        $gantike = "https://www.youtube.com/embed/";

        $data = [
            'judul' => Request()->judul,
            'konten' => Request()->konten,
            'tanggal' => Request()->tanggal,
            'link' => str_replace($gantiDari, $gantike, $input),
            'thumbnail' => $fileName,
        ];

        $this->Kegiatan->AddData($data);
        return redirect()->route('kegiatan')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Kegiatan->ShowData($id)) {
            abort('404');
        }
        $data = [
            'kegiatan' => $this->Kegiatan->ShowData($id)
        ];
        return view('admin.kegiatan.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'judul' => 'required',
            'tanggal' => 'required',
            'konten' => 'required',
            'thumbnail' => 'mimes:jpg,jpeg,png|max:2024',
        ], [
            'judul.required' => 'Judul kegiatan Wajib Diisi !!',
            'taggal.required' => 'Tanggal kegiatan Wajib Diisi !!',
            'konten.required' => 'Isi kegiatan Wajib Diisi !!',
            'thumbnail.mimes' => 'Thumbnail Dalam Format JPG, JPEG, PNG !!',
        ]);

        if (Request()->thumbnail <> "") {
            $file = Request()->thumbnail;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('thumbnail'), $fileName);

            $input = request()->link;
            $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
            $gantike = "https://www.youtube.com/embed/";


            $data = [
                'judul' => Request()->judul,
                'konten' => Request()->konten,
                'tanggal' => Request()->tanggal,
                'link' => str_replace($gantiDari, $gantike, $input),
                'thumbnail' => $fileName,
            ];
            $this->Kegiatan->EditData($id, $data);
        } else {

            $input = request()->link;
            $gantiDari = ["https://youtu.be/", "https://www.youtube.com/live/", "https://www.youtube.com/watch?v="];
            $gantike = "https://www.youtube.com/embed/";


            $data = [
                'judul' => Request()->judul,
                'konten' => Request()->konten,
                'tanggal' => Request()->tanggal,
                'link' => str_replace($gantiDari, $gantike, $input),

            ];
            $this->Kegiatan->EditData($id, $data);
        }
        return redirect()->route('kegiatan')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $kegiatan = $this->Kegiatan->ShowData($id);
        if ($kegiatan->thumbnail <> "") {
            unlink(public_path('thumbnail') . '/' . $kegiatan->thumbnail);
        }

        $this->Kegiatan->DeleteData($id);
        return redirect()->route('kegiatan')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
