<?php

namespace App\Exports;

use App\Models\MapPartner;
use Maatwebsite\Excel\Concerns\FromCollection;

class MapExportPartner implements FromCollection
{

    public function collection()
    {
        $data = MapPartner::select(['name','code','pop'])->get();
        $data->prepend(['name','code','pop']);
        return $data;
    }
}
