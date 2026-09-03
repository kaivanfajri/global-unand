<?php

namespace App\Http\Controllers;

use App\Models\DosenModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;

class expertController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexhome()
    {
        $item['fakultas'] = DB::table('tb_fakultas')
        ->leftJoin('tb_jurusan', 'tb_fakultas.id', '=', 'tb_jurusan.id_fakultas')
        ->leftJoin('tb_dosen', 'tb_jurusan.id', '=', 'tb_dosen.id_jurusan')
        ->select(
            'tb_fakultas.nama_fakultas',
            'tb_jurusan.nama_jurusan',
            DB::raw('SUM(CASE WHEN tb_dosen.is_verified = 1 THEN 1 ELSE 0 END) as dosen_count')
        )
        ->groupBy('tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan')
        ->get()
        ->groupBy('nama_fakultas');


        $item['dosen'] = DB::table('tb_dosen')
        ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
        ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
        ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
        ->where('tb_dosen.is_verified', 1) // Menambahkan kondisi where untuk is_verified
        ->orderBy('tb_dosen.id', 'desc')
        ->paginate(9);




    return view('landing_page.expert', $item);
    }

    public function search(Request $request)
    {
        $item['fakultas'] = DB::table('tb_fakultas')
        ->leftJoin('tb_jurusan', 'tb_fakultas.id', '=', 'tb_jurusan.id_fakultas')
        ->leftJoin('tb_dosen', 'tb_jurusan.id', '=', 'tb_dosen.id_jurusan')
        ->select(
            'tb_fakultas.nama_fakultas',
            'tb_jurusan.nama_jurusan',
            DB::raw('SUM(CASE WHEN tb_dosen.is_verified = 1 THEN 1 ELSE 0 END) as dosen_count')
        )
        ->groupBy('tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan')
        ->get()
        ->groupBy('nama_fakultas');


        $search = $request->input('search');

        $dosen = DB::table('tb_dosen')
        ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
        ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
        ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
        ->where('tb_dosen.is_verified', 1) // Membatasi ke is_verified = 1
        ->where(function ($query) use ($search) {
            $query->where('tb_dosen.nama', 'LIKE', "%{$search}%")
                ->orWhere('tb_fakultas.nama_fakultas', 'LIKE', "%{$search}%")
                ->orWhere('tb_jurusan.nama_jurusan', 'LIKE', "%{$search}%");
        })
        ->orderBy('tb_dosen.id', 'desc')
        ->paginate(9);

        return view('landing_page.expert', $item, compact('dosen'));

    }


    public function expert_faculty($nama_fakultas)
    {
        $item['fakultas'] = DB::table('tb_fakultas')
        ->leftJoin('tb_jurusan', 'tb_fakultas.id', '=', 'tb_jurusan.id_fakultas')
        ->leftJoin('tb_dosen', 'tb_jurusan.id', '=', 'tb_dosen.id_jurusan')
        ->select(
            'tb_fakultas.nama_fakultas',
            'tb_jurusan.nama_jurusan',
            DB::raw('SUM(CASE WHEN tb_dosen.is_verified = 1 THEN 1 ELSE 0 END) as dosen_count')
        )
        ->groupBy('tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan')
        ->get()
        ->groupBy('nama_fakultas');

        $dosen = DB::table('tb_dosen')
        ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
        ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
        ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
        ->where('tb_fakultas.nama_fakultas', $nama_fakultas)
        ->where('tb_dosen.is_verified', 1)  // Membatasi ke is_verified = 1
        ->orderBy('tb_dosen.id', 'desc')
        ->paginate(9);


        return view('landing_page.expert_faculty', $item, compact('dosen', 'nama_fakultas'));



    }

    public function expert_major($nama_jurusan)
    {
        $item['fakultas'] = DB::table('tb_fakultas')
        ->leftJoin('tb_jurusan', 'tb_fakultas.id', '=', 'tb_jurusan.id_fakultas')
        ->leftJoin('tb_dosen', 'tb_jurusan.id', '=', 'tb_dosen.id_jurusan')
        ->select(
            'tb_fakultas.nama_fakultas',
            'tb_jurusan.nama_jurusan',
            DB::raw('SUM(CASE WHEN tb_dosen.is_verified = 1 THEN 1 ELSE 0 END) as dosen_count')
        )
        ->groupBy('tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan')
        ->get()
        ->groupBy('nama_fakultas');

        
        $dosen = DB::table('tb_dosen')
            ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
            ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
            ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
            ->where('tb_jurusan.nama_jurusan', $nama_jurusan)
            ->where('tb_dosen.is_verified', 1)  // Membatasi ke is_verified = 1
            ->orderBy('tb_dosen.id', 'desc')
            ->paginate(9);

        return view('landing_page.expert_major', $item, compact('dosen', 'nama_jurusan'));



    }

    public function detailexpert($nama)
    {


        $data['dosen'] = DB::table('tb_dosen')
            ->select('tb_dosen.*', 'tb_fakultas.nama_fakultas', 'tb_jurusan.nama_jurusan', 'tb_dosen.id as id')
            ->where('tb_dosen.nama', $nama)
            ->join('tb_fakultas', 'tb_dosen.id_fakultas', '=', 'tb_fakultas.id')
            ->join('tb_jurusan', 'tb_dosen.id_jurusan', '=', 'tb_jurusan.id')
            ->first();
        return view('landing_page.expertdetail', $data);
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
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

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
