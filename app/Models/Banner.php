<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    use HasFactory;
    public function tampildata()
    {
        return DB::table('banners')->orderBy('id', 'Desc')->get();
    }
    public function tampildatawhatsapp()
    {
        return DB::table('banners')
            ->where('button_text', 'whatsapp')
            ->get();
    }
    public function tampildatainstagram()
    {
        return DB::table('banners')
            ->where('button_text', 'instagram')
            ->get();
    }
    public function tampildatafacebook()
    {
        return DB::table('banners')
            ->where('button_text', 'facebook')
            ->get();
    }
    public function ShowData($id)
    {
        return DB::table('banners')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('banners')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('banners')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('banners')->where('id', $id)->update($data);
    }
}
