<?php

namespace App\Http\Controllers;

use App\Models\Panduan;
use Illuminate\Http\Request;

class PanduanController extends Controller
{
    private $Panduan;
    public function __construct()
    {
        $this->Panduan = new Panduan();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'panduan' => $this->Panduan->tampildata()
        ];
        return view('admin.panduan.panduan', $data);
    }
    public function show($filename)
    {
        $filePath = public_path('dokumen/' . $filename);

        // Check if the file exists
        if (file_exists($filePath)) {
            // Determine the MIME type of the file
            $mimeType = mime_content_type($filePath);

            // You can set the appropriate content type for different file types here
            $headers = [
                'Content-Type' => $mimeType,
            ];

            // Return the file with appropriate headers
            return response()->file($filePath, $headers);
        } else {
            // Handle the case when the file does not exist
            abort(404);
        }
    }
    public function tambah()
    {
        return view('admin.panduan.create');
    }
    public function insert()
    {
        Request()->validate([
            'panduan' => 'required|mimes:pdf,docx,xlsx,ppt,|max:5024',
        ], [
            'panduan.required' => 'Dokumen Wajib Diisi !!',
            'panduan.mimes' => 'Dokumen Dalam Format PDF, DOCX, PPT,XLSX !!',
        ]);

        $file = Request()->panduan;
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('dokumen'), $fileName);
        $data = [
            'panduan' => $fileName,
        ];
        $this->Panduan->AddData($data);
        return redirect()->route('panduan')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->Panduan->ShowData($id)) {
            abort('404');
        }
        $data = [
            'panduan' => $this->Panduan->ShowData($id)
        ];
        return view('admin.panduan.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'panduan' => 'mimes:pdf,docx,xlsx,ppt,|max:5024',
        ], [
            'panduan.mimes' => 'Dokumen Dalam Format PDF, DOCX, PPT,XLSX !!',
        ]);

        if (Request()->panduan <> "") {
            $file = Request()->panduan;
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('dokumen'), $fileName);
            $data = [
                'panduan' => $fileName,
            ];
            $this->Panduan->EditData($id, $data);
        } else {
            $data = [];
            $this->Panduan->EditData($id, $data);
        }
        return redirect()->route('panduan')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $panduan = $this->Panduan->ShowData($id);
        if ($panduan->panduan <> "") {
            unlink(public_path('dokumen') . '/' . $panduan->panduan);
        }

        $this->Panduan->DeleteData($id);
        return redirect()->route('panduan')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
