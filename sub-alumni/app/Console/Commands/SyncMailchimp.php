<?php

namespace App\Console\Commands;

use App\Models\Mahasiswa;
use App\Services\MailchimpService;
use Illuminate\Console\Command;

class SyncMailchimp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mailchimp:sync 
                            {--limit=0 : Batasi jumlah data (0 = semua)} 
                            {--force : Abaikan limit konfigurasi .env}
                            {--dry-run : Uji coba sinkronisasi tanpa membuat API call}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi data alumni ke Mailchimp Audience (cocok untuk dataset besar)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai sinkronisasi ke Mailchimp...');

        try {
            $mc = new MailchimpService();
            $confLimit = (int) config('mailchimp.sync_limit', 500);
            $optLimit  = (int) $this->option('limit');
            $force     = $this->option('force');
            $dryRun    = $this->option('dry-run');

            if ($dryRun) {
                $this->warn('Menjalankan dalam MODE DRY-RUN (Simulasi). Tidak ada data nyata yang dikirim ke Mailchimp.');
            }

            // Tentukan effective limit
            if ($optLimit > 0) {
                $limit = $optLimit;
                $this->comment("Menggunakan limit dari option: {$limit}");
            } elseif ($force) {
                $limit = 0; // Unlimited
                $this->comment("Force mode: Limit dinonaktifkan (Sync semua data)");
            } else {
                $limit = $confLimit;
                if ($limit > 0) {
                    $this->comment("Menggunakan limit dari konfigurasi .env: {$limit}");
                }
            }

            $query = Mahasiswa::where('email', 'not like', '%@example.com')
                ->whereNotNull('email')
                ->orderBy('id', 'desc');

            $totalData = $query->count();
            
            // Jika ada limit, sesuaikan total
            if ($limit > 0 && $limit < $totalData) {
                $totalData = $limit;
                $this->warn("Hanya akan memproses {$limit} data terbaru.");
            }

            $this->info("Total data yang akan diproses: {$totalData}");
            
            $bar = $this->output->createProgressBar($totalData);
            $bar->start();

            $syncedTotal = 0;
            $errorsTotal = 0;
            $processed   = 0;

            // Gunakan chunk untuk efisiensi memori (ambil per 500)
            $query->chunk(500, function ($alumni) use ($mc, $bar, $limit, $dryRun, &$syncedTotal, &$errorsTotal, &$processed) {
                // Break jika sudah mencapai limit global
                if ($limit > 0 && $processed >= $limit) {
                    return false; // Stop chunking
                }
                
                // Jika chunk ini akan melebihi limit, potong
                $chunkData = $alumni;
                if ($limit > 0 && ($processed + $alumni->count()) > $limit) {
                    $remaining = $limit - $processed;
                    $chunkData = $alumni->take($remaining);
                }

                $mappedData = $chunkData->map(function ($m) {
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
                    ];
                })->toArray();

                // Sync chunk ini (limit=0 karena kita handle limit di luar)
                $result = $mc->syncAlumni($mappedData, 0, false, null, $dryRun);

                $syncedTotal += $result['synced'];
                $errorsTotal += count($result['errors']);
                $processed   += count($mappedData);
                
                $bar->advance(count($mappedData));

                // Jika ada error fatal (quota/compliance), bisa stop? 
                // Untuk CLI, kita lanjut saja tapi catat error, kecuali user Ctrl+C
            });

            $bar->finish();
            $this->newLine(2);

            $this->info("Selesai!");
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Processed', $processed],
                    ['Synced Success', $syncedTotal],
                    ['Errors/Skipped', $errorsTotal],
                ]
            );

        } catch (\Throwable $e) {
            $this->error("Terjadi kesalahan: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
