<?php

namespace App\Http\Controllers;

use App\Models\programs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class ProgramController extends Controller
{
    private $Program;
    public function __construct()
    {
        $this->Program = new programs();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'program' => $this->Program->tampildata()
        ];
        return view('admin.program.program', $data);
    }

    public function show($id)
    {
        $data = [
            'program' => $this->Program->ShowData($id)
        ];
        return view('admin.program.show', $data);
    }

    public function tambah()
    {
        return view('admin.program.create');
    }
    public function insert()
    {
        Request()->validate([
            'title' => 'required',
            'content' => 'required',
        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'content.required' => 'Content Wajib Diisi !!',
        ]);


        $data = [
            'title' => Request()->title,
            'content' => Request()->content,
        ];

        $this->Program->AddData($data);
        return redirect()->route('program')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {

        $data['program'] = DB::table('tb_programs')->where('id_programs', $id)->first();
        return view('admin.program.update', $data);
    }
    
    public function update($id)
    {
        Request()->validate([
            'title' => 'required',
            'content' => 'required',
        ], [
            'title.required' => 'Title Wajib Diisi !!',
            'content.required' => 'Content Wajib Diisi !!',
        ]);


        $data = [
            'title' => Request()->title,
            'content' => Request()->content,
        ];
        $this->Program->EditData($id, $data);

        return redirect()->route('program')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $program = $this->Program->ShowData($id);


        $this->Program->DeleteData($id);
        return redirect()->route('program')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}