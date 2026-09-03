<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        "activity_point",
        // "jenis_kelamin",
        "foto",
        "nama_lengkap",
        "nim",
        "tgl_lahir",
        "kota",
        "negara",
        "telp",
        "email",
        "jabatan",
        "nama_perusahaan",
        "telp_perusahaan",
        "email_perusahaan",
        "alamat_perusahaan",
        "alamat",
        "tahun_masuk",
        "tahun_lulus",
        "fakultas",
        "program_studi",
        "pekerjaan",
        "hobi",
        "ijazah",
        'wakaf',
        "verified",
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'mahasiswa_id');
    }
}
