<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class MahasiswaExport implements FromView, Responsable
{
    use Exportable;

    public $fileName = ""; // Changed from private to public for testability
    private $filter;
    private $value;

    public function __construct($filter, $value)
    {
        $this->filter = $filter;
        $this->value = $value;
        $this->fileName = $this->generateFileName();
    }

    /**
     * Generate unique filename based on filters and current date
     * 
     * @return string
     */
    private function generateFileName(): string
    {
        $fileName = date('Y_m_d') . "_Mahasiswa";

        foreach ($this->value as $value) {
            $fileName .= "_" . $value;
        }

        return $fileName . ".xlsx";
    }

    /**
     * Apply filter with fakultas variant matching.
     */
    private function applySmartFilter($query, string $filterField, string $filterValue): void
    {
        if ($filterField === 'fakultas') {
            if ($filterValue === '__TANPA_FAKULTAS__') {
                $query->where(function($q) {
                    $q->whereNull('fakultas')
                      ->orWhere('fakultas', '')
                      ->orWhereRaw('TRIM(fakultas) = ""');
                });
            } else {
                $query->where(function($q) use ($filterValue) {
                    $q->where('fakultas', '=', $filterValue)
                      ->orWhere('fakultas', '=', "Fakultas {$filterValue}");
                });
            }
        } else {
            $query->where($filterField, '=', $filterValue);
        }
    }

    /**
     * Return view with filtered mahasiswa data
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function view(): View
    {
        $filters = $this->filter;
        $values = $this->value;

        return view('app.pages.admin.mahasiswa.export', [
            'mahasiswas' => Mahasiswa::where(function ($query) use ($filters, $values) {
                foreach ($filters as $index => $filter) {
                    $this->applySmartFilter($query, $filter, $values[$index]);
                }
            })->get(),
            'print' => false
        ]);
    }
}
