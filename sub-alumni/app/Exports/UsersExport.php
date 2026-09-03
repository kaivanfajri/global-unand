<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class UsersExport implements FromView, Responsable
{
    use Exportable;

    /**
     * @return \Illuminate\Support\Collection
     */

    private $fileName = "";

    public function __construct($filter, $value)
    {
        $this->filter = $filter;
        $this->value = $value;

        $this->fileName = date('Y_m_d') . "_mahasiswa_" . $this->filter . "_" . $this->value . ".xlsx";
    }

    public function view(): View
    {
        return view('app.exports.mahasiswas', [
            'mahasiswas' => Mahasiswa::where($this->filter, "LIKE", "%" . $this->value . "%")->get()
        ]);
    }
}
