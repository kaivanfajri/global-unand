<?php

namespace App\Exports;

use App\Models\MapInternationalStudent;
use App\Models\MapVisitingProfessor;
use Maatwebsite\Excel\Concerns\FromCollection;

class MapExport implements FromCollection
{
    private $table;
    public function __construct($table)
    {
        $this->table = $table;
    }
    public function collection()
    {
        if ($this->table == 'map_international_students') {
            $data = MapInternationalStudent::select(['name','code','pop'])->get();
        } else if ($this->table == 'map_visiting_professors') {
            $data = MapVisitingProfessor::select(['name','code','pop'])->get();
        }

        $data->prepend(['name','code','pop']);
        return $data;
    }
}
