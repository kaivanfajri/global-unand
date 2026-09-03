<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $user = User::get();
        return view('Admin.User.index', ['users' => $user]);
    }

    public function tambah()
    {
        $this->middleware('auth');
        return view('Admin.User.tambah');
    }

    public function insert()
    {
        Request()->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required',
        ], [
            'name.required' => 'Nama Lengkap Wajib Diisi',
            'email.required' => 'Email Wajib Diisi',
            'password.required' => 'Password Wajib Diisi',
        ]);

        $data = [
            'name' => Request()->name,
            'email' => Request()->email,
            'password' => Hash::make('password'),
        ];

        $user = User::insert($data);

        if($user)
        {
            return redirect()->route('user')->with('pesan', 'Data Berhasil Disimpan');
        }

        return redirect()->route('tambahuser')->with('pesan', 'Data Gagal Disimpan');

    }

    public function edit($id)
    {
        $user = User::where('id', $id)->first();
        return view('Admin.User.edit', ['users' => $user]);
    }

    public function update($id)
    {
        Request()->validate([
            'name' => 'required',
            'email' => 'required',
        ], [
            'name.required' => 'Nama Lengkap Wajib Diisi',
            'email.required' => 'Email Wajib Diisi',
        ]);

        if (Request()->password <> "") {
            $data = [
                'name' => Request()->name,
                'email' => Request()->email,
                'password' => Hash::make(Request()->password),
            ];
            $user = User::where('id', $id)->update($data);

        }else{

            $data = [
                    'name' => Request()->name,
                    'email' => Request()->email,
            ];
            $user = User::where('id', $id)->update($data);
        }


        if($user)
        {
            return redirect()->route('user')->with('pesan', 'Data Berhasil Diedit');
        }

        return redirect()->route('edituser')->with('pesan', 'Data Gagal Diedit');

    }

    public function delete($id)
    {
        $user = User::where('id', $id)->delete();

        if($user)
        {
            return redirect()->route('user')->with('pesan', 'Data Berhasil Dihapus');
        }

        return redirect()->route('user')->with('pesan', 'Data Gagal Dihapus');

    }
}
