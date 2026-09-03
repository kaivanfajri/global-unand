<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;
    public function tampildata()
    {
        $id_kategoris = DB::table('news')->select('id_kategori')->whereNotNull('id_kategori')->groupBy('id_kategori')->pluck('id_kategori');
        return DB::table('kategoris')->whereIn('id', $id_kategoris)->orderBy('id', 'asc')->get();
    }
    public function ShowData($id)
    {
        return DB::table('kategoris')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('kategoris')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('kategoris')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('kategoris')->where('id', $id)->update($data);
    }
}
