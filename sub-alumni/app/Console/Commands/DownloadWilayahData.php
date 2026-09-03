<?php

/**
 * Download data wilayah Indonesia dari wilayah.id
 * Sumber: https://wilayah.id (data Kemendagri)
 * 
 * Jalankan: php artisan wilayah:download
 */

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DownloadWilayahData extends Command
{
    protected $signature = 'wilayah:download {--force : Force re-download even if files exist}';
    protected $description = 'Download data wilayah Indonesia dari wilayah.id';

    /**
     * API Base URL
     */
    private const BASE_URL = 'https://wilayah.id/api';

    /**
     * Delay between API requests (microseconds)
     */
    private const DELAY_PROVINCE = 100000;  // 100ms
    private const DELAY_DISTRICT = 50000;   // 50ms

    /**
     * Data storage path
     */
    private string $dataPath;

    public function handle(): int
    {
        $this->dataPath = storage_path('app/data');
        $force = $this->option('force');

        // Check if data already exists
        if (!$force && $this->dataExists()) {
            $this->info('Data files already exist. Use --force to re-download.');
            return 0;
        }

        $this->info('🇮🇩 Downloading Indonesia Region Data from wilayah.id');
        $this->info(str_repeat('=', 52));

        $this->ensureDataDirectory();

        // Download all data
        $provinces = $this->downloadProvinces();
        if (!$provinces) {
            return 1;
        }

        $regencies = $this->downloadRegencies($provinces);
        $districts = $this->downloadDistricts($regencies);

        $this->showSummary($provinces, $regencies, $districts);

        return 0;
    }

    /**
     * Check if data files already exist
     */
    private function dataExists(): bool
    {
        return file_exists("{$this->dataPath}/provinces.json")
            && file_exists("{$this->dataPath}/regencies.json")
            && file_exists("{$this->dataPath}/districts.json");
    }

    /**
     * Ensure data directory exists
     */
    private function ensureDataDirectory(): void
    {
        if (!is_dir($this->dataPath)) {
            mkdir($this->dataPath, 0755, true);
        }
    }

    /**
     * Download provinces data
     */
    private function downloadProvinces(): ?array
    {
        $this->info("\n📍 Step 1: Downloading Provinces...");
        
        $response = $this->downloadJson(self::BASE_URL . '/provinces.json');
        
        if (!$response || empty($response['data'])) {
            $this->error('Failed to download provinces data!');
            return null;
        }

        $provinces = $response['data'];
        $this->info("   Ditemukan " . count($provinces) . " provinsi");
        
        $this->saveJson('provinces.json', $provinces);
        
        return $provinces;
    }

    /**
     * Download regencies (cities/kabupaten) for all provinces
     */
    private function downloadRegencies(array $provinces): array
    {
        $this->info("\n📍 Step 2: Downloading Regencies (Cities)...");
        
        $allRegencies = [];
        $bar = $this->output->createProgressBar(count($provinces));
        $bar->start();

        foreach ($provinces as $province) {
            $response = $this->downloadJson(self::BASE_URL . "/regencies/{$province['code']}.json");
            
            if ($response && !empty($response['data'])) {
                foreach ($response['data'] as $regency) {
                    $allRegencies[] = [
                        'code' => $regency['code'],
                        'name' => $regency['name'],
                        'province_code' => $province['code'],
                        'province_name' => $province['name'],
                    ];
                }
            }
            
            $bar->advance();
            usleep(self::DELAY_PROVINCE);
        }

        $bar->finish();
        $this->newLine();
        $this->info("   Ditemukan " . count($allRegencies) . " kota/kabupaten");

        // Sort alphabetically
        usort($allRegencies, fn($a, $b) => strcmp($a['name'], $b['name']));
        
        $this->saveJson('regencies.json', $allRegencies);

        return $allRegencies;
    }

    /**
     * Download districts (kecamatan) for all regencies
     */
    private function downloadDistricts(array $regencies): array
    {
        $this->info("\n📍 Step 3: Downloading Districts (Kecamatan)...");
        $this->info("   This may take a while...");
        
        $allDistricts = [];
        $bar = $this->output->createProgressBar(count($regencies));
        $bar->start();

        foreach ($regencies as $regency) {
            $response = $this->downloadJson(self::BASE_URL . "/districts/{$regency['code']}.json");
            
            if ($response && !empty($response['data'])) {
                foreach ($response['data'] as $district) {
                    $allDistricts[] = [
                        'code' => $district['code'],
                        'name' => $district['name'],
                        'regency_code' => $regency['code'],
                        'regency_name' => $regency['name'],
                        'province_code' => $regency['province_code'],
                    ];
                }
            }
            
            $bar->advance();
            usleep(self::DELAY_DISTRICT);
        }

        $bar->finish();
        $this->newLine();
        $this->info("   Ditemukan " . count($allDistricts) . " kecamatan");

        $this->saveJson('districts.json', $allDistricts);

        return $allDistricts;
    }

    /**
     * Show download summary
     */
    private function showSummary(array $provinces, array $regencies, array $districts): void
    {
        $this->newLine();
        $this->info(str_repeat('=', 52));
        $this->info('✅ Download Complete!');
        $this->table(
            ['Data', 'Count', 'File'],
            [
                ['Provinces', count($provinces), 'storage/app/data/provinces.json'],
                ['Regencies', count($regencies), 'storage/app/data/regencies.json'],
                ['Districts', count($districts), 'storage/app/data/districts.json'],
            ]
        );
    }

    /**
     * Download JSON from URL
     */
    private function downloadJson(string $url): ?array
    {
        try {
            $response = Http::timeout(30)->get($url);
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            $this->warn("   ⚠ Failed to download: {$url}");
        }
        return null;
    }

    /**
     * Save data to JSON file
     */
    private function saveJson(string $filename, array $data): void
    {
        file_put_contents(
            "{$this->dataPath}/{$filename}",
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
