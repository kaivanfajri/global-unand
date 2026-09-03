<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Page extends Model
{
    public function TampilData()
    {
        return DB::table('pages')
        ->select('*', 'pages.id as id', 'pages.title as title_page', 'menus.title as title_menu')
        ->join('menus', 'pages.menu_id', 'menus.id')
        ->get();
    }

    public function DetailData($id)
    {
        $view_page = DB::table('pages')
        ->where('id', $id)
        ->first()->view_page;

        DB::table('pages')->where('id', $id)->update(['view_page' => ++$view_page]);

        return DB::table('pages')
        ->select('*', 'pages.id as id', 'pages.title as title_page')
        ->join('menus', 'pages.menu_id', 'menus.id')
        ->where('pages.id', $id)
        ->first();
    }

    public function DetailDataPage($nama_route)
    {
        $view_page = DB::table('pages')
        ->where('id', $nama_route)
        ->first()->view_page;

        DB::table('pages')->where('id', $nama_route)->update(['view_page' => ++$view_page]);

        return DB::table('pages')
        ->select('*', 'pages.id as id', 'pages.title as title_page')
        ->join('menus', 'pages.menu_id', 'menus.id')
        ->where('pages.id', $nama_route)
        ->first();
    }

    public function TambahData($data)
    {
        DB::table('pages')->insert($data);
    }

    public function EditData($id, $data)
    {
        DB::table('pages')->where('id', $id)->update($data);
    }

    public function HapusData($id)
    {
        DB::table('pages')->where('id', $id)->delete();
    }
}
