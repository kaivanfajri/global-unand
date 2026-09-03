<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class ClientController extends Controller
{
    private $Client;

    public function __construct()
    {
        $this->middleware('auth');
        $this->Client = new Client();
    }
    public function index()
    {
        $data = [
            'clients' => $this->Client->TampilData(),
            'content' => DB::table('client_contents')->where('id', 1)->first(),
        ];
        return view('Admin.Client.index', $data);
    }

    public function tambah()
    {
        return view('Admin.Client.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'logo' => 'required|mimes:jpg,jpeg,png,svg|max:1024',
        ], [
            'logo.required' => 'logo Wajib Diisi !!',
        ]);

        $file = Request()->logo;
        $fileName = time().'.'.$file->extension();
        $file->move(public_path('assets/foto'), $fileName);

        $data = [
            'logo' => $fileName,
            'url' => Request()->url,
        ];

        $this->Client->TambahData($data);
        return redirect()->route('client')->with('pesan', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $data = [
            'clients' => $this->Client->DetailData($id),
        ];
        return view('Admin.Client.edit', $data);

    }

    public function update($id)
    {
        Request()->validate([
            'logo' => 'mimes:jpg,jpeg,png,svg|max:1024',
        ]);

        if (Request()->logo <> "") {
            $file = Request()->logo;
            $fileName = time().'.'.$file->extension();
            $file->move(public_path('assets/foto'), $fileName);

            $data = [
                'logo' => $fileName,
                'url' => Request()->url,
            ];
            $this->Client->EditData($id, $data);

        }else{
            $data = [
                'url' => Request()->url,
            ];
            $this->Client->EditData($id, $data);
        }

        return redirect()->route('client')->with('pesan', 'Data Berhasil Diedit');
    }

    public function delete($id)
    {
        $client = $this->Client->DetailData($id);
        if ($client->logo <> "") {
            unlink(public_path('assets/foto') . '/' . $client->logo);
        }
        $this->Client->HapusData($id);
        return redirect()->route('client')->with('pesan', 'Data Berhasil Dihapus');
    }


    public function update_content(Request $r, $id){

        $validator = Validator::make($r->all(), [
            'title' => 'required',
            'deskripsi' => 'required',

        ], [
            'title.required' => 'Title wajib diisi',
            'deskripsi.required' => 'Deskripsi wajib diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = ClientContent::where('id', $id)->update([
            'title' => $r->title,
            'deskripsi' => $r->deskripsi,
            'updated_at' => NOW()
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('client')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }

    }
}
