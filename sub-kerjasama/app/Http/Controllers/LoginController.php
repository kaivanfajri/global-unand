<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\UserModel;

class LoginController extends Controller
{
    public function index()
    {

        return view('auth.login');
    }
    public function profil()
    {

        return view('page.profil');
    }

    public function editprofil(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'username' => 'required',
            'password' => 'required',
            'nama_lengkap' => 'required',
            'no_telp' => 'required',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = UserModel::where('id', $id)->update([
            'username' => $r->username,
            'password' => Hash::make($r->password),
            'nama_lengkap' => $r->nama_lengkap,
            'no_telp' => $r->no_telp,
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('profil')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->route('profil')->with('error', 'Data Gagal Update');
        }
    }



    public function aksilogin(Request $r)
    {
        $login = $r->validate([
            'username' => ['required'],
            'password' => ['required'],

        ]);
        // dd(Auth::guard('adminapp')->attempt($login));


        if (Auth::guard('adminapp')->attempt($login)) {


            $r->session()->regenerate();
            $data = DB::table('tb_user')
                ->where('username', '=', $r->username)
                ->get();
            DB::table('tb_user')
                ->where('username', '=', $r->username)
                ->update([
                    'status' => 'on',
                    'updated_at' => NOW()
                ]);
            return redirect()->route('home');
        }

        return back();
    }


    public function logout(Request $r)
    {


        Auth::guard('adminapp')->logout();
        $r->session()->regenerateToken();

        return redirect()->route('home');
    }


    public function user()
    {
        $data['user'] = DB::table('tb_user')
            ->leftjoin('tb_spbu', 'tb_user.spbu', '=', 'tb_spbu.nomor_spbu')
            ->get();
        return view('page.user', $data);
    }
    public function input()
    {
        $data['spbu'] = DB::table('tb_spbu')->get();
        return view('page.user_add', $data);
    }

    public function simpan(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'username' => 'required',
            'password' => 'required',
            'nama_lengkap' => 'required',
            'no_telp' => 'required',
            'level_user' => 'required'


        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = UserModel::insert([
            'username' => $r->username,
            'password' => Hash::make($r->password),
            'nama_lengkap' => $r->nama_lengkap,
            'no_telp' => $r->no_telp,
            'level_user' => $r->level_user,
            'spbu' => $r->spbu,

        ]);

        if ($simpan == TRUE) {
            return redirect('user')->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect('adduser')->with('error', 'Data Gagal Disimpan');
        }
    }



    public function edit($id)
    {
        $data['user'] = DB::table('tb_user')->where('id', $id)->first();
        $data['spbu'] = DB::table('tb_spbu')->get();

        return view('page.user_update', $data);
    }
    public function update(Request $r, $id)
    {
        // dd($id);
        $validator = Validator::make($r->all(), [
            'username' => 'required',
            'password' => 'required',
            'nama_lengkap' => 'required',
            'no_telp' => 'required'

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = UserModel::where('id', $id)->update([
            'username' => $r->username,
            'password' => Hash::make($r->password),
            'nama_lengkap' => $r->nama_lengkap,
            'no_telp' => $r->no_telp

        ]);

        if ($simpan == TRUE) {
            return redirect()->route('profil')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->route('profil')->with('error', 'Data Gagal Update');
        }
    }


    public function hapus($id)
    {
        $hapus = DB::table('tb_user')->where('id', $id)->delete();
        if ($hapus == TRUE) {
            return response()->json(['success' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json('error', 'Data Gagal Dihapus');
        }
    }
}
