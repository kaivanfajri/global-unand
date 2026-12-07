<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\User;
use App\Services\ImportDataValidator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Str;

class MahasiswaImport implements ToCollection
{
    use Importable;

    private array $errors = [];
    private int $successCount = 0;
    private ImportDataValidator $validator;

    public function __construct(ImportDataValidator $validator = null)
    {
        $this->validator = $validator ?? new ImportDataValidator();
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    public function collection(Collection $rows)
    {
        // Load kota dari file JSON lokal
        $citiesPath = public_path('data/regencies.json');
        if (!file_exists($citiesPath)) {
            $citiesPath = storage_path('app/data/regencies.json');
        }
        if (file_exists($citiesPath)) {
            $citiesData = json_decode(file_get_contents($citiesPath), true);
            // Trim nama kota karena ada yang mengandung spasi di akhir (e.g. "Jakarta Utara ")
            $cities = collect($citiesData)->pluck('name')->map(fn($name) => trim($name));
        } else {
            $cities = DB::table('cities')->get()->pluck('city');
        }

        $countries = DB::table('countries')->get()->pluck('name');
        $validFakultas = DB::table('fakultas')->pluck('name')->toArray();

        $citiesLower = $cities->map(fn($item) => strtolower($item))->toArray();
        $countriesLower = $countries->map(fn($item) => strtolower($item))->toArray();

        DB::transaction(function () use ($rows, $cities, $countries, $validFakultas, $citiesLower, $countriesLower) {
            foreach ($rows as $no => $row) {
                if ($no == 0) continue;

                $baris = $no + 1;

                // Pastikan kolom cukup
                if (count($row) < 20) {
                    $this->errors[] = "Baris {$baris}: Jumlah kolom tidak lengkap (minimal 20 kolom)";
                    continue;
                }

                $email = trim($row[7]);
                $nim = trim($row[2]);
                $tgl_lahir = trim($row[3]);
                $kota = trim($row[5]);
                $negara = trim($row[6]);
                $fakultas = trim($row[11]);
                $tahun_masuk = trim($row[9]);
                $tahun_lulus = trim($row[10]);

                // Validasi NIM
                if (!$nim) {
                    $this->errors[] = "Baris {$baris}: NIM harus diisi";
                    continue;
                }
                if (!is_numeric($nim)) {
                    $this->errors[] = "Baris {$baris}: NIM '{$nim}' harus berupa angka";
                    continue;
                }

                // Validasi email (hapus semua spasi dalam email)
                if (!$email) {
                    $email = "email_" . uniqid() . "@example.com";
                }
                $email = strtolower(str_replace(' ', '', $email));
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[] = "Baris {$baris}: Email '{$email}' tidak valid";
                    continue;
                }

                // Validasi tanggal lahir
                if ($tgl_lahir) {
                    $parsed = $this->validator->parseDate($tgl_lahir);
                    if ($parsed === false) {
                        $this->errors[] = "Baris {$baris}: Format tanggal '{$tgl_lahir}' tidak valid (gunakan YYYY-MM-DD, DD-MM-YYYY, YYYY/MM/DD, atau DD/MM/YYYY)";
                        continue;
                    }
                    $tgl_lahir = $parsed;
                } else {
                    $tgl_lahir = null;
                }

                // Validasi tahun (handle berbagai format)
                if ($tahun_masuk && !is_numeric($tahun_masuk)) {
                    if (preg_match('/^(\d{4})[\/\-](\d{4})$/', $tahun_masuk, $m)) {
                        $tahun_masuk = $m[1]; // "2009/2010" → "2009"
                    } elseif (preg_match('/(\d{4})/', $tahun_masuk, $m)) {
                        $tahun_masuk = $m[1]; // "03 Agustus 2009" → "2009"
                    } else {
                        $this->errors[] = "Baris {$baris}: Tahun masuk '{$tahun_masuk}' tidak valid";
                        continue;
                    }
                }
                if ($tahun_lulus && !is_numeric($tahun_lulus)) {
                    if (preg_match('/^(\d{4})[\/\-](\d{4})$/', $tahun_lulus, $m)) {
                        $tahun_lulus = $m[2]; // "2013/2014" → "2014"
                    } elseif (preg_match('/(\d{4})/', $tahun_lulus, $m)) {
                        $tahun_lulus = $m[1]; // "5 AGUSTUS 2013" → "2013"
                    } else {
                        $this->errors[] = "Baris {$baris}: Tahun lulus '{$tahun_lulus}' tidak valid";
                        continue;
                    }
                }

                // Validasi fakultas
                if ($fakultas && !in_array($fakultas, $validFakultas)) {
                    $this->errors[] = "Baris {$baris}: Fakultas '{$fakultas}' tidak terdaftar di sistem";
                    continue;
                }

                // Validasi kota
                if ($kota) {
                    $kotaResult = $this->validator->validateLocation($kota, $cities, $citiesLower, 'Kota');
                    if ($kotaResult['error']) {
                        $this->errors[] = "Baris {$baris}: {$kotaResult['error']}";
                        continue;
                    }
                    $kota = $kotaResult['value'];
                }

                // Validasi negara
                if ($negara) {
                    $negaraResult = $this->validator->validateLocation($negara, $countries, $countriesLower, 'Negara');
                    if ($negaraResult['error']) {
                        $this->errors[] = "Baris {$baris}: {$negaraResult['error']}";
                        continue;
                    }
                    $negara = $negaraResult['value'];
                }

                // Build data
                $data = [
                    'nama_lengkap'      => trim($row[1]),
                    'nim'               => $nim,
                    'tgl_lahir'         => $tgl_lahir,
                    'alamat'            => trim($row[4]),
                    'kota'              => $kota,
                    'negara'            => $negara,
                    'email'             => $email,
                    'telp'              => trim($row[8]),
                    'tahun_masuk'       => $tahun_masuk,
                    'tahun_lulus'       => $tahun_lulus,
                    'fakultas'          => $fakultas,
                    'program_studi'     => trim($row[12]),
                    'pekerjaan'         => trim($row[13]),
                    'jabatan'           => trim($row[14]),
                    'nama_perusahaan'   => trim($row[15]),
                    'telp_perusahaan'   => trim($row[16]),
                    'email_perusahaan'  => trim($row[17]),
                    'alamat_perusahaan' => trim($row[18]),
                    'hobi'              => trim($row[19]),
                    'verified'          => 1,
                ];

                // Upsert: update jika NIM sudah ada, insert jika belum
                $lastData = DB::table('mahasiswas')->where('nim', $nim)->first();

                if ($lastData) {
                    $x = $lastData->id;
                    DB::table('mahasiswas')->where('id', $x)->update($data);
                } else {
                    $x = DB::table('mahasiswas')->insertGetId($data);
                }

                // Buat user jika belum ada (cek mahasiswa_id DAN email)
                if (!DB::table('users')->where('mahasiswa_id', $x)->exists()
                    && !DB::table('users')->where('email', $email)->exists()) {
                    $username = str_replace(" ", "_", strtolower($row[1]));
                    $username = DB::table('users')->where('username', $username)->exists()
                        ? $username . '_' . Str::random(4)
                        : $username;

                    DB::table('users')->insert([
                        'roles' => "mahasiswa",
                        'mahasiswa_id' => $x,
                        'email' => $email,
                        'username' => $username,
                        'password' => Hash::make(trim($row[9]) . substr($username, 0, 3)),
                    ]);
                }

                $this->successCount++;
            }
        });
    }
}
