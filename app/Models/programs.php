<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class programs extends Model
{
    use HasFactory;
    protected $table = 'tb_programs';
    protected $filetable = [
        'id_programs',
        'title',
        'content',
    ];

    public function ShowData($title)
    {
        DB::table('tb_programs')
            ->where('title', $title);

        DB::table('tb_programs')->where('title', $title);

        return DB::table('tb_programs')->where('title', $title)->first();
    }

    public function AddData($data)
    {
        DB::table('tb_programs')->insert($data);
    }

    public function tampildata()
    {
        return DB::table('tb_programs')->orderBy('id_programs', 'Desc')->get();
    }

    public function DeleteData($id)
    {
        DB::table('tb_programs')->where('id_programs', $id)->delete();
    }

    public function EditData($id, $data)
    {
        DB::table('tb_programs')->where('id_programs', $id)->update($data);
    }

    public function HitungData()
    {
        return DB::table('tb_programs')->count();
    }
}
