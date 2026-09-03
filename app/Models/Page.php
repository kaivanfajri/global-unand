<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Page extends Model
{
    use HasFactory;
    public function TampilData()
    {
        return DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->join('navbars', 'navbars.id', '=', 'pages.navbar_id')
            ->get();
    }

    public function TampilDataUrl($nama_route)
    {
        return DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->join('navbars', 'navbars.id', '=', 'pages.navbar_id')
            ->where('navbars.title', $nama_route)
            ->limit(4)
            ->get();
    }

    public function TampilDatauser()
    {
        return DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'users.id', '=', 'pages.user_id')
            ->limit(4)
            ->get();
    }
    public function ShowData($id)
    {

        $dilihat = DB::table('pages')
            ->where('id', $id)
            ->first()->dilihat;

        DB::table('pages')->where('id', $id)->update(['dilihat' => ++$dilihat]);

        return DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'pages.user_id', '=', 'users.id')
            ->where('pages.id', $id)
            ->first();
    }


    public function ShowData1($nama_route)
    {
        return DB::table('pages')
            ->select('*', 'pages.id as id')
            ->join('users', 'pages.user_id', '=', 'users.id')
            ->where('pages.id', $nama_route)
            ->first();
    }

    public function AddData($data)
    {
        DB::table('pages')->insert($data);
    }
    public function EditData($id, $data)
    {
        DB::table('pages')->where('id', $id)->update($data);
    }
    public function DeleteData($id)
    {
        DB::table('pages')->where('id', $id)->delete();
    }
}
