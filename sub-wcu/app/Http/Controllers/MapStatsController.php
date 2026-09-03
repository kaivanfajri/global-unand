<?php

namespace App\Http\Controllers;

use App\Exports\MapExport;
use App\Imports\MapImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class MapStatsController extends Controller
{
    public function mapstats()
    {

        return view('page.mapstats.form');
    }


    public function upload(Request $request)
    {
        $folderName = '/data/';

        $type = $request->input('type');
        if ($type == "International Student") {
            $table = 'map_international_students';
            $file_csv = 'student_population.csv';
        } else if ($type == "Visiting Professor") {
            $table = 'map_visiting_professors';
            $file_csv = 'professor_population.csv';
        } else {
            abort(403, 'Type of file is not supported.');
        }

        $file = $request->file('excel_file');

        // Check extension
        $extension = $file->getClientOriginalExtension();
        if ($extension != 'xls' && $extension != 'xlsx') {
            abort(403, 'File extension is not supported.');
        }

        // Upload
        $unique = Str::random(10);
        $file_name = $unique . '.' . $extension;
        $storage_path = storage_path('app');
        $file->move($storage_path, $file_name);

        // Convert
        Excel::import(new MapImport($table), $storage_path . '/' . $file_name);

        // Remove storage file
        File::delete($storage_path . '/' . $file_name);

        // // Export to csv
        // Excel::store(new MapExport($table), public_path() . $folderName . $file_csv, null, \Maatwebsite\Excel\Excel::CSV);

        // Redirect back
        return redirect()->back()->with('success', "Berhasil import data!");
    }
}
