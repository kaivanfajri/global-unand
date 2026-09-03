<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DosenModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginDosenRequest;
use App\Http\Requests\RegisterDosenRequest;
use App\Models\FakultasModel;
use App\Models\JurusanModel;
use App\Models\ResearchModel;
use App\Notifications\DosenVerified;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;




class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexlogin()
    {

        return view ('dosen.dosen_login');
    }

    public function register()
    {
        return view('dosen.register', [
            'fakultas' => FakultasModel::all(),
            // 'jurusan' => JurusanModel::all(),
        ]);

    }

    public function getJurusan($id){
        $jurusan = JurusanModel::where('id_fakultas', $id)->get();
        return response()->json($jurusan);

    }
    public function homedosen(){

        if (!Auth::guard('dosenapp')->check()) {
            return Redirect::to('/sub-wcu/dosen')->with('login_dulu', 'Harap login terlebih dahulu');
        }
        $data['fakultas'] = DB::table('tb_dosen')
            ->select('tb_dosen.*', 'tb_dosen.id as id_dosen', 'tb_fakultas.nama_fakultas')
            ->where('tb_dosen.id', Auth::guard('dosenapp')->user()->id)
            ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
            ->first();

        $data['jurusan'] = DB::table('tb_dosen')
            ->select('tb_dosen.*', 'tb_dosen.id as id_dosen', 'tb_jurusan.nama_jurusan')
            ->where('tb_dosen.id', Auth::guard('dosenapp')->user()->id)
            ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
            ->first();


        return view('dosen.homedosen', $data);
        // $data ['fakultas'] = DB::table('tb_dosen')
        // ->select('*', 'tb_dosen.id as id_dosen')
        // ->where('id', Auth::guard('dosenapp')->user()->id)
        // ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')

        // ->get();
        // return view('dosen.homedosen', $data);
    }

    public function dosenregister(RegisterDosenRequest $rd){
        if ($rd->validated()) {

        //     $file = $rd->file('foto');

        // // Debugging
        // dd($file);

            $fileName = null; // Inisialisasi variabel

            $file = $rd->file('foto');
            if ($file) {
                $fileName = $file->getClientOriginalName();
                $file->move(public_path('gambar/dosen/'), $fileName);
            }

            DosenModel::create([
                'nidn' => $rd->nidn,
                'nama' => $rd->nama,
                'foto' => $fileName, // Pastikan fileName didefinisikan
                'email' => $rd->email,
                'password' => Hash::make($rd->password),
                'id_fakultas' => $rd->id_fakultas,
                'id_jurusan' => $rd->id_jurusan
            ]);

            return redirect()->route('login_dosen')
                             ->with('pesan', 'Registrasi Berhasil, Tunggu Verifikasi Dari Admin agar bisa melakukan login');
        }
    }

    public function dosenlogin(LoginDosenRequest $ld){
        if ($ld->validated()) {

            // Mencari user dosen berdasarkan NIDN
            $userdosen = \App\Models\DosenModel::where('nidn', $ld->nidn)->first();

            // Cek apakah dosen ditemukan dan diverifikasi
            if ($userdosen && !$userdosen->is_verified) {
                return back()->with('verifikasi', 'Akun anda belum diverifikasi oleh Admin.');
            }

            // Proses login
            if (Auth::guard('dosenapp')->attempt(['nidn' => $ld->nidn, 'password' => $ld->password])) {
                return redirect('/sub-wcu/dosen/home_dosen')->with('login', 'Anda berhasil login 👋');
            } else {
                return back()->with('gagal_login', 'NIDN / Password anda salah!');
            }
        }

    }

    public function logout_dosen(Request $r)
    {


    Auth::guard('dosenapp')->logout();
    $r->session()->regenerateToken();

    return redirect()->route('login_dosen');
    }


    public function index_profil()
    {
        $data ['dosen1'] = Auth::guard('dosenapp')->user();
        $data['dosen'] = DB::table('tb_dosen')->where('id', Auth::guard('dosenapp')->user()->id)->first();
        $data['fakultas'] = DB::table('tb_fakultas')->get();
        $data['jurusan'] = DB::table('tb_jurusan')->where('id_fakultas', Auth::guard('dosenapp')->user()->id_fakultas)->get();



            return view('dosen.profil', $data);
        // return view('dosen.profil', [
        //     'fakultas' => FakultasModel::all(),
        //     'jurusan' => JurusanModel::all(),
        // ]);

    }

    public function edit_profil($id)
    {
        $data['tb_dosen'] = DB::table('tb_dosen')->where('id', $id)->first();

        return view('dosen.profil', $data);
    }

    public function update_profil(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'nidn' => 'required',
            'nama' => 'required',
            'email' => 'required',
            'id_fakultas' => 'required',
            'id_jurusan' => 'required',

        ], [
            'nidn.required' => '⚠ NIDN wajib dipiih',
            'nama.required' => '⚠ Nama wajib diisi',
            'email.required' => '⚠ Email wajib diisi',
            'id_fakultas.required' => '⚠ Fakultas wajib dipilih',
            'id_jurusan.required' => '⚠ Jurusan wajib dipilih',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('foto');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('gambar/dosen/', $fileName);
        }

        if ($file) {

            $simpan = DosenModel::where('id', $id)->update([
                'nidn' => $r->nidn,
                'nama' => $r->nama,
                'email' => $r->email,
                'id_fakultas' => $r->id_fakultas,
                'id_jurusan' => $r->id_jurusan,
                'foto' => $fileName,
                'created_at' => NOW()
            ]);
        } else {
            $simpan = DosenModel::where('id', $id)->update([
                'nidn' => $r->nidn,
                'nama' => $r->nama,
                'email' => $r->email,
                'id_fakultas' => $r->id_fakultas,
                'id_jurusan' => $r->id_jurusan,
                'created_at' => NOW()
            ]);
        }

        if ($simpan == TRUE) {
            return redirect()->route('profil_dosen')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }

    }

    public function index_biografi()
    {

    return view('dosen.bio');
    }

    public function update_bio(Request $r, $id){
        $validator = Validator::make($r->all(), [
            'paragraf1' => 'required',
            'paragraf2' => 'required',
            'paragraf3' => 'required',
            'paragraf4' => 'required',

        ], [
            'paragraf1.required' => '⚠ Paragraf 1 wajib diisi',
            'paragraf2.required' => '⚠ Paragraf 2 wajib diisi',
            'paragraf3.required' => '⚠ Paragraf 3 wajib diisi',
            'paragraf4.required' => '⚠ Paragraf 4 wajib diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $simpan = DosenModel::where('id', $id)->update([
            'paragraf1' => $r->paragraf1,
            'paragraf2' => $r->paragraf2,
            'paragraf3' => $r->paragraf3,
            'paragraf4' => $r->paragraf4,
            'created_at' => NOW()
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('biografi')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }



    public function ganti_pass()
    {

    return view('dosen.ganti_password');
    }

    public function update_password(Request $r, $id){

        $validator = Validator::make($r->all(), [
            'password' => 'required',

        ], [
            'password.required' => '⚠ Password baru tidak boleh kosong!',


        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }


        $simpan = DosenModel::where('id', $id)->update([
            'password'=>Hash::make($r->password),
            'created_at' => NOW()
        ]);

        if ($simpan == TRUE) {
            return redirect()->route('gantipassword')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }



    // research_dosen
    public function research(){
        $data['research'] = DB::table('research')
        ->select('*', 'research.id as id')
        ->join('research_kategori', 'research.id_kategori', '=', 'research_kategori.id')
        ->where('author', '=', Auth::guard('dosenapp')->user()->nama)
        ->orderBy('research.id', 'desc')
        ->get();

        return view('dosen.research_dosen.index', $data);
    }

    public function add_research(){
        $data['kategori'] = DB::table('research_kategori')->get();

        return view('dosen.research_dosen.add', $data);
    }


    public function simpan_research(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'id_kategori' => 'required',
            'title' => 'required',
            'content' => 'required',
            'gambar' => 'required',
            'tanggal' => 'required',
        ], [
            'id_kategori.required' => '⚠ Kategori wajib dipilih',
            'title.required' => '⚠ Judul wajib diisi',
            'content.required' => '⚠ Content wajib diisi',
            'gambar.required' => '⚠ Gambar wajib diisi',
            'tanggal.required' => '⚠ Tanggal wajib diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        $file = $r->file('gambar');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('gambar/research/', $fileName);
        }


        $simpan = ResearchModel::insert([
            'author' => Auth::guard('dosenapp')->user()->nama,
            'id_kategori' => $r->id_kategori,
            'title' => $r->title,
            'content' => $r->content,
            'tanggal' => $r->tanggal,
            'gambar' => $fileName ?? '-',
            'tanggal' => $r->tanggal,
            'slug' => Str::slug($r->title),
            'created_at' => NOW(),
            'tags' => json_encode($r->tags)

        ]);

        if ($simpan == TRUE) {
            return redirect()->route('dosen_research')->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->route('dosen_add_research')->with('error', 'Data Gagal Disimpan');
        }
    }


    public function lihat_research($id)
    {
        $data['research'] = DB::table('research')
            ->where('id', $id)
            ->first();

        return view('dosen.research_dosen.detail', $data);
    }

    public function edit_research($id)
    {
        $data = [
            'research' => DB::table('research')
                ->where('id', $id)
                ->first(),
            'kategori' => DB::table('research_kategori')
                ->get()

        ];
        return view('dosen.research_dosen.update', $data);
    }

    public function update_research(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'id_kategori' => 'required',
            'title' => 'required',
            'content' => 'required',
            'tanggal' => 'required',
        ], [
            'id_kategori.required' => '⚠ Kategori wajib dipilih',
            'title.required' => '⚠ Judul wajib diisi',
            'content.required' => '⚠ Content wajib diisi',

            'tanggal.required' => '⚠ Tanggal wajib diisi',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('gambar');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('gambar/research/', $fileName);
        }

        if ($file) {

            $simpan = ResearchModel::where('id', $id)->update([
                'id_kategori' => $r->id_kategori,
                'title' => $r->title,
                'content' => $r->content,
                'tanggal' => $r->tanggal,
                'gambar' => $fileName ?? '-',
                'tanggal' => $r->tanggal,
                'slug' => Str::slug($r->title),
                'created_at' => NOW(),
                'tags' => json_encode($r->tags)
            ]);
        } else {
            $simpan = ResearchModel::where('id', $id)->update([
                'id_kategori' => $r->id_kategori,
                'title' => $r->title,
                'content' => $r->content,
                'tanggal' => $r->tanggal,
                'tanggal' => $r->tanggal,
                'slug' => Str::slug($r->title),
                'created_at' => NOW(),
                'tags' => json_encode($r->tags)

            ]);
        }

        if ($simpan == TRUE) {
            return redirect()->route('dosen_research')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }

    public function hapus_research($id)
    {
        $hapus = DB::table('research')->where('id', $id)->delete();
        if ($hapus == TRUE) {
            return response()->json(['success' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json('error', 'Data Gagal Dihapus');
        }
    }



    // halaman admin - kelola dosen
    public function index_admin_dosen()
    {
        $item['dosen'] = DB::table('tb_dosen')
        ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
        ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
        ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
        ->orderBy('tb_dosen.id', 'desc')
        ->get();

    return view('page.dosen.index', $item);
    }


    public function add_dosen(){
        return view('page.dosen.add', [
            'fakultas' => FakultasModel::all(),
            // 'jurusan' => JurusanModel::all(),
        ]);
    }

    public function lihat_dosen($id)
    {
        $item['dosen'] = DB::table('tb_dosen')
        ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
        ->where('tb_dosen.id', $id)
        ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
        ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
        ->first();

        return view('page.dosen.lihat', $item);
    }

    public function hapus_dosen($id)
    {
        $hapus = DB::table('tb_dosen')->where('id', $id)->delete();
        if ($hapus == TRUE) {
            return response()->json(['success' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json('error', 'Data Gagal Dihapus');
        }
    }


    public function verifikasi_dosen(){

        $dosens = DB::table('tb_dosen')->where('is_verified', false)->get();
        return view('page.dosen.verifikasi', compact('dosens'));
    }


    public function verifyDosenUpdate(DosenModel $user){

         // Verifikasi dosen
        $user->is_verified = true;
        $user->save();


        // Mengirimkan notifikasi verifikasi melalui email

        // $user->notify(new DosenVerified());

        // Redirect ke rute yang mengarah ke halaman verifikasi dosen
        return redirect()->route('verifikasi_dosen')->with('berhasil', 'Dosen berhasil diverifikasi.');


        // $dosens = DB::table('tb_dosen')->where('is_verified', false)->get();
        // return view('page.dosen.verifikasi', compact('dosens'));
    }




}
