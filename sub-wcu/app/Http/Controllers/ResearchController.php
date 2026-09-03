<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\ResearchKategori;
use App\Models\ResearchModel;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;




class ResearchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    //  kategori research
    public function kategori()
    {
        $data['research'] = DB::table('research_kategori')->get();
        return view('page.research.kategori.index', $data);
    }

    public function add_kategori()
    {
        return view('page.research.kategori.add');
    }

    public function simpan_kategori(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'nama_kategori' => 'required',
            'gambar' => 'required',
            'deskripsi' => 'required',
        ], [
            'nama_kategori.required' => '⚠ Nama Kategori wajib diisi',
            'gambar.required' => '⚠ Gambar wajib diisi',
            'deskripsi.required' => '⚠ Deskripsi wajib diisi',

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


        $simpan = ResearchKategori::insert([
            'nama_kategori' => $r->nama_kategori,
            'gambar' => $fileName ?? '-',
            'deskripsi' => $r->deskripsi,
            'created_at' => NOW()

        ]);

        if ($simpan == TRUE) {
            return redirect()->route('admin_research_kategori')->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->route('addkategori')->with('error', 'Data Gagal Disimpan');
        }
    }

    public function edit_kategori($id)
    {
        $data['research'] = DB::table('research_kategori')->where('id', $id)->first();
        return view('page.research.kategori.update', $data);
    }

    public function update_kategori(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'nama_kategori' => 'required',
            'deskripsi' => 'required',
        ], [
            'nama_kategori.required' => '⚠ Nama Kategori wajib diisi',
            'deskripsi.required' => '⚠ Deskripsi wajib diisi',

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

            $simpan = ResearchKategori::where('id', $id)->update([
                'nama_kategori' => $r->nama_kategori,
                'gambar' => $fileName,
                'deskripsi' => $r->deskripsi,
                'updated_at' => NOW()
            ]);
        } else {
            $simpan = ResearchKategori::where('id', $id)->update([
                'nama_kategori' => $r->nama_kategori,
                'deskripsi' => $r->deskripsi,
                'updated_at' => NOW()
            ]);
        }

        if ($simpan == TRUE) {
            return redirect()->route('admin_research_kategori')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }


    public function hapus_kategori($id)
    {
        $hapus = DB::table('research_kategori')->where('id', $id)->delete();
        if ($hapus == TRUE) {
            return response()->json(['success' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json('error', 'Data Gagal Dihapus');
        }
    }



    // data research
    public function research_data()
    {
        $data['research'] = DB::table('research')
            ->select('*', 'research.id as id')
            ->join('research_kategori', 'research.id_kategori', '=', 'research_kategori.id')
            ->orderBy('research.id', 'desc')
            ->get();
        return view('page.research.data_research.index', $data);
    }

    public function add_research()
    {
        $data = [
            'dosen' => DB::table('tb_dosen')->get(),
            'kategori' => DB::table('research_kategori')->get()
        ];

        return view('page.research.data_research.add', $data);
    }

    public function simpan_research(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'author' => 'required',
            'id_kategori' => 'required',
            'title' => 'required',
            'content' => 'required',
            'gambar' => 'required',
            'tanggal' => 'required',
            'tags' => 'required',
        ], [
            'author.required' => '⚠ Peneliti wajib dipilih',
            'id_kategori.required' => '⚠ Kategori wajib dipilih',
            'title.required' => '⚠ Judul wajib diisi',
            'content.required' => '⚠ Content wajib diisi',
            'gambar.required' => '⚠ Gambar wajib diisi',
            'tanggal.required' => '⚠ Tanggal wajib diisi',
            'tags.required' => '⚠ Tags wajib diisi',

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
            'author' => $r->author,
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
            return redirect()->route('admin_research')->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->route('addresearch')->with('error', 'Data Gagal Disimpan');
        }
    }

    public function edit_research($id)
    {
        $data = [
            'research' => DB::table('research')
                ->where('id', $id)
                ->first(),
            'kategori' => DB::table('research_kategori')
                ->get(),
            'dosen' => DB::table('tb_dosen')->get(),

        ];

        return view('page.research.data_research.update', $data);
    }

    public function update_research(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'author' => 'required',
            'id_kategori' => 'required',
            'title' => 'required',
            'content' => 'required',
            'tanggal' => 'required',
            'tags' => 'required',
        ], [
            'author.required' => '⚠ Peneliti wajib dipilih',
            'id_kategori.required' => '⚠ Kategori wajib dipilih',
            'title.required' => '⚠ Judul wajib diisi',
            'content.required' => '⚠ Content wajib diisi',
            'tags.required' => '⚠ Tags wajib diisi',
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
                'author' => $r->author,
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
                'author' => $r->author,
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
            return redirect()->route('admin_research')->with('success', 'Data Berhasil Update');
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

    public function lihat_research($id)
    {
        $data['research'] = DB::table('research')
            ->where('id', $id)
            ->first();

        return view('page.research.data_research.detail', $data);
    }



    public function indexhome()
    {
        $data['research'] = DB::table('research_kategori')
                ->orderBy('id', 'desc')
                ->paginate(9);
        return view('landing_page.research_kategori', $data);
    }


    public function research($nama_kategori)
    {

        $data = [
            'semua_research' => DB::table('research')
                ->select('*')
                ->orderBy('research.id', 'desc')
                ->limit(5)
                ->get(),
            'research' => DB::table('research')
                ->select('*', 'research.id as id', 'research.gambar as gambar_content' )
                ->join('research_kategori', 'research.id_kategori', '=', 'research_kategori.id')
                ->where('research_kategori.nama_kategori', $nama_kategori)
                ->orderBy('research.id', 'desc')
                ->paginate('4'),
            'kategori' => DB::table('research')
                ->select('*', 'research.id as id')
                ->join('research_kategori', 'research.id_kategori', '=', 'research_kategori.id')
                ->where('research_kategori.nama_kategori', $nama_kategori)
                ->limit(1)
                ->first()

        ];

        return view('landing_page.research', $data);
    }

    public function research_detail($slug)
    {
        $data = [
            'research' => DB::table('research')
                ->select('*', 'research.id as id')
                ->where('research.slug', $slug)
                ->first(),
            'semua_research' => DB::table('research')
                ->select('*')
                ->orderBy('research.id', 'desc')
                ->limit(5)
                ->get(),
        ];


        return view('landing_page.detail_research', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
