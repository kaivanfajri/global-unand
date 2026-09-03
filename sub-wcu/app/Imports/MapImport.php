<?php

namespace App\Imports;

use App\Exports\MapExport;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Facades\Excel;

class MapImport implements ToCollection
{
    use Importable;

    private $table;

    public function __construct($table)
    {
        $this->table = $table;
    }

    public function collection(Collection $collection)
    {
        DB::transaction(function () use ($collection) {
            DB::table($this->table)->delete();
            $collection = $collection
                ->map(function ($row) {
                    return [
                        'name' => $row[0],
                        'code' => $row[1],
                        'pop' => $row[2],
                    ];
                });
            $collection->shift();
            DB::table($this->table)->insert($collection->toArray());
        });
    }
}
