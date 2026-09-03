<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

/**
 * Service for validating and parsing import data
 * 
 * Extracted from MahasiswaImport to improve testability
 * and follow Single Responsibility Principle.
 * 
 * @since 12 Feb 2026 - Refactoring for better test quality
 */
class ImportDataValidator
{
    /**
     * Parse tanggal dari berbagai format ke Y-m-d.
     * 
     * Supports:
     * - Excel numeric dates (e.g., 44331)
     * - YYYY-MM-DD, YYYY/MM/DD
     * - DD-MM-YYYY, DD/MM/YYYY
     * 
     * @param mixed $date Date value to parse
     * @return string|false Formatted date (Y-m-d) or false on failure
     */
    public function parseDate($date): string|false
    {
        // Handle Excel Numeric Date (e.g. 38353)
        if (is_numeric($date)) {
            try {
                return Date::excelToDateTimeObject($date)->format('Y-m-d');
            } catch (\Throwable $e) {
                // Ignore and try patterns
            }
        }

        $formats = [
            '/^\d{4}-\d{2}-\d{2}$/' => 'Y-m-d',
            '/^\d{4}\/\d{2}\/\d{2}$/' => 'Y/m/d',
            '/^\d{2}-\d{2}-\d{4}$/' => 'd-m-Y',
            '/^\d{2}\/\d{2}\/\d{4}$/' => 'd/m/Y',
        ];

        foreach ($formats as $pattern => $format) {
            if (preg_match($pattern, $date)) {
                try {
                    return Carbon::createFromFormat($format, $date)->format('Y-m-d');
                } catch (\Exception $e) {
                    return false;
                }
            }
        }

        return false;
    }

    /**
     * Validasi lokasi (kota/negara) terhadap daftar yang tersedia.
     * 
     * Features:
     * - Exact match (case insensitive)
     * - Prefix matching for cities (e.g., "Padang" matches "Kota Padang")
     * - Space-insensitive matching
     * - Typo tolerance using Levenshtein distance
     * 
     * @param string $value Location value to validate
     * @param \Illuminate\Support\Collection $list List of valid locations
     * @param array $listLower Lowercase version of list for comparison
     * @param string $label Label for error messages ('Kota' or 'Negara')
     * @return array ['value' => string|null, 'error' => string|null]
     */
    public function validateLocation(string $value, $list, array $listLower, string $label): array
    {
        $valueLower = strtolower($value);

        // Exact match
        $key = array_search($valueLower, $listLower);
        if ($key !== false) {
            return ['value' => $value, 'error' => null];
        }

        // Untuk kota: coba match dengan prefix dan juga tanpa spasi
        if ($label === 'Kota') {
            $prefixes = ['kota ', 'kabupaten ', 'kota administrasi '];
            foreach ($prefixes as $prefix) {
                $key = array_search($prefix . $valueLower, $listLower);
                if ($key !== false) {
                    return ['value' => $value, 'error' => null];
                }
            }

            // Match tanpa spasi (e.g. "Sawah Lunto" → "sawahlunto" cocok "kota sawahlunto")
            $valueNoSpace = str_replace(' ', '', $valueLower);
            
            // Coba cari match dengan membandingkan versi tanpa spasi dan tanpa prefix dari database
            foreach ($listLower as $key => $item) {
                // Bersihkan item database dari prefix standard
                $itemClean = str_replace(['kota ', 'kabupaten ', 'kota administrasi '], '', $item);
                $itemNoSpace = str_replace(' ', '', $itemClean);
                
                // Cek exact match pada versi bersih
                if ($itemNoSpace === $valueNoSpace) {
                     return ['value' => $value, 'error' => null];
                }
                
                // Cek Levenshtein pada versi bersih (untuk typo dikit seperti Sidempuan vs Sidimpuan)
                // Threshold 1 atau 2 tergantung panjang string
                if (levenshtein($itemNoSpace, $valueNoSpace) <= 1) {
                     return ['value' => $value, 'error' => null];
                }
            }
        }

        // Cari saran dengan levenshtein distance (fallback ke logic lama untuk cases lain)
        $suggestion = $list->filter(fn($item) => levenshtein(strtolower($item), $valueLower) <= 2)->first();

        if ($suggestion) {
            return ['value' => null, 'error' => "{$label} '{$value}' tidak ditemukan, mungkin yang dimaksud '{$suggestion}'"];
        }

        return ['value' => null, 'error' => "{$label} '{$value}' tidak ditemukan"];
    }
}
