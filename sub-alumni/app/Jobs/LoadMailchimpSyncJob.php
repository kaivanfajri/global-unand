<?php

namespace App\Jobs;

use App\Models\Mahasiswa;
use Carbon\Carbon;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * "Loader Job" yang bertugas spawn SyncMailchimpChunkJob untuk setiap chunk alumni.
 *
 * Pola ini direkomendasikan Laravel Docs untuk menghindari dispatch ribuan job
 * sekaligus dari HTTP request. Loader job kecil ini di-dispatch dari controller,
 * lalu ia sendiri yang menambahkan chunk jobs ke batch yang sama.
 *
 * Sumber: https://github.com/laravel/docs/blob/12.x/queues.md
 * "Dispatching an Initial Laravel Batch to Dynamically Add More Jobs"
 */
class LoadMailchimpSyncJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 1;
    public int $timeout = 120;

    /**
     * @param int    $limit Batas jumlah kontak (0 = semua)
     * @param bool   $includeBirthdayFields Sertakan UMUR field
     * @param string|null $tag Tag Mailchimp opsional
     */
    public function __construct(
        protected int     $limit = 0,
        protected bool    $includeBirthdayFields = false,
        protected ?string $tag = null,
    ) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        Log::info('LoadMailchimpSyncJob: Mulai query alumni dan spawn chunk jobs', [
            'limit'   => $this->limit,
            'has_tag' => !empty($this->tag),
        ]);

        $query = Mahasiswa::where('email', 'not like', '%@example.com')
            ->whereNotNull('email')
            ->orderBy('id', 'desc');

        // Filter birthday: hanya alumni yang berulang tahun HARI INI
        // Ini aktif saat dipanggil dari BirthdayCardController::manualSyncMailchimp()
        if ($this->includeBirthdayFields && !empty($this->tag)) {
            $query->whereDay('tgl_lahir', Carbon::now()->day)
                  ->whereMonth('tgl_lahir', Carbon::now()->month)
                  ->whereNotNull('tgl_lahir');

            // Di local/development: hanya sync fakultas Dev agar tidak mencemari audience
            if (app()->environment('local')) {
                $query->where('fakultas', 'Dev');
                Log::info('LoadMailchimpSyncJob: Birthday mode (LOCAL) — hanya fakultas Dev');
            } else {
                Log::info('LoadMailchimpSyncJob: Birthday mode — semua alumni berulang tahun hari ini');
            }
        }

        $chunkSize   = 500;
        $chunkJobs   = [];
        $totalMapped = 0;

    
        if ($this->limit > 0) {
            $alumni = $query->limit($this->limit)->get();

            $mapped = $alumni->map(function ($m) {
                $tahunMasuk = $m->tahun_masuk;
                if (str_contains($tahunMasuk, '/')) {
                    $tahunMasuk = explode('/', $tahunMasuk)[0];
                }
                $tahunMasuk = trim((string) $tahunMasuk);

                return [
                    'email'        => $m->email,
                    'nama_lengkap' => $m->nama_lengkap,
                    'nim'          => $m->nim,
                    'fakultas'     => $m->fakultas,
                    'tahun_masuk'  => $tahunMasuk,
                    'program_studi'=> $m->program_studi,
                    'umur'         => $m->tgl_lahir ? Carbon::parse($m->tgl_lahir)->age : null,
                ];
            })->toArray();

            if (!empty($mapped)) {
                $chunkJobs[] = new SyncMailchimpChunkJob(
                    $mapped,
                    $this->includeBirthdayFields,
                    $this->tag
                );
                $totalMapped = count($mapped);
            }
        } else {
            // Unlimited: gunakan chunk() agar tidak load semua ke memori
            $query->chunk($chunkSize, function ($alumni) use (&$chunkJobs, &$totalMapped) {
                $mapped = $alumni->map(function ($m) {
                    $tahunMasuk = $m->tahun_masuk;
                    if (str_contains($tahunMasuk, '/')) {
                        $tahunMasuk = explode('/', $tahunMasuk)[0];
                    }
                    $tahunMasuk = trim((string) $tahunMasuk);

                    return [
                        'email'        => $m->email,
                        'nama_lengkap' => $m->nama_lengkap,
                        'nim'          => $m->nim,
                        'fakultas'     => $m->fakultas,
                        'tahun_masuk'  => $tahunMasuk,
                        'program_studi'=> $m->program_studi,
                        'umur'         => $m->tgl_lahir ? Carbon::parse($m->tgl_lahir)->age : null,
                    ];
                })->toArray();

                $chunkJobs[] = new SyncMailchimpChunkJob(
                    $mapped,
                    $this->includeBirthdayFields,
                    $this->tag
                );

                $totalMapped += count($mapped);
            });
        }

        if (empty($chunkJobs)) {
            Log::warning('LoadMailchimpSyncJob: Tidak ada alumni yang ditemukan untuk di-sync.');
            return;
        }

        Log::info("LoadMailchimpSyncJob: Menambahkan " . count($chunkJobs) . " chunk jobs ke batch ({$totalMapped} kontak total)");

        // Tambahkan semua chunk jobs ke batch yang sama (dieksekusi secara paralel)
        $this->batch()->add($chunkJobs);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('LoadMailchimpSyncJob: Gagal load data alumni', [
            'error' => $exception->getMessage(),
        ]);
    }
}
