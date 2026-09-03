<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    private $User;
    public function __construct()
    {
        $this->User = new User();
        $this->middleware('auth');
    }
    public function index()
    {
        $data = [
            'user' => $this->User->tampildata()
        ];
        return view('admin.user.user', $data);
    }
    public function tambah()
    {
        return view('admin.user.create');
    }
    public function insert()
    {
        Request()->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required'
        ], [
            'name.required' => 'Nama Wajib Diisi !!',
            'email.required' => 'Email Wajib Diisi !!',
            'password.required' => 'Password Wajib Diisi !!',
        ]);

        $data = [
            'name' => Request()->name,
            'email' => Request()->email,
            'password' => Hash::make('password'),

        ];

        $this->User->AddData($data);
        return redirect()->route('user')->with('pesan', 'Data Berhasil Di Tambahkan');
    }
    public function edit($id)
    {
        if (!$this->User->ShowData($id)) {
            abort('404');
        }
        $data = [
            'user' => $this->User->ShowData($id)
        ];
        return view('admin.user.update', $data);
    }
    public function update($id)
    {
        Request()->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ], [
            'name.required' => 'Nama Wajib Diisi !!',
            'email.required' => 'Email Wajib Diisi !!',
            'password.required' => 'Password Wajib Diisi !!',
        ]);
        if (Request()->password <> "") {
            $data = [
                'name' => Request()->name,
                'email' => Request()->email,
                'password' => Hash::make('password'),
            ];
            $this->User->EditData($id, $data);
        }
        $data = [
            'name' => Request()->name,
            'email' => Request()->email,
            'password' => Hash::make('password'),
        ];
        $this->User->EditData($id, $data);
        return redirect()->route('user')->with('pesan', 'Data Berhasil Di Edit');
    }
    public function hapus($id)
    {
        $this->User->DeleteData($id);
        return redirect()->route('user')->with('pesanhapus', 'Data Behasil Dihapus');
    }
}
