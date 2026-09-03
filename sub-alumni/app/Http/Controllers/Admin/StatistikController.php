<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class StatistikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stats = Cache::remember('admin_statistik_dashboard', 60 * 60, function () {
            $top_5 = $this->getCityRank(5);
            $top_5_country = DB::table('countries')->where('pop', '>', 0)->orderBy('pop', 'desc')->limit(5)->get();

            $total_student = DB::table('mahasiswas')->count();

            $verified_student = DB::table('mahasiswas')->where('verified', 1)->count();
            $unverified_student = DB::table('mahasiswas')->where('verified', 0)->count();
            $hired_student = DB::table('mahasiswas')->whereNotNull('nama_perusahaan')->where('nama_perusahaan', '!=', '-')->where('verified', 1)->count();
            $department_count = DB::table('program_studis')->count();

            $null_fields = ["foto", "nama_lengkap", "nim", "telp", "email", "alamat", "tahun_masuk", "tahun_lulus", "fakultas", "program_studi", "ijazah"];

            $not_completed = DB::table('mahasiswas')
                ->where(function ($query) use ($null_fields) {
                    foreach ($null_fields as $field) {
                        $query->orWhereNull($field);
                    }
                })
                ->where('verified', 1)
                ->count();

            $news_published = DB::table('news')->count();
            $event_hosted = DB::table('events')->count();
            $success_story = DB::table('story_successes')->count();
            $open_career = DB::table('lokers')->count();

            $department = DB::table('mahasiswas')->select('fakultas', DB::raw('count(*) as count'))->groupBy('fakultas')->whereNotNull('fakultas')->orderBy('count', 'desc')->get();

            // Count alumni with empty kota field
            $empty_kota_count = DB::table('mahasiswas')
                ->where(function ($q) {
                    $q->whereNull('kota')->orWhere('kota', '')->orWhere('kota', 'LIKE', '%Loading%');
                })
                ->count();

            // Total alumni in Indonesia (from IDN.csv population data)
            $idnCsvPath = public_path('data/IDN.csv');
            $alumni_indonesia_count = 0;
            if (file_exists($idnCsvPath)) {
                $handle = fopen($idnCsvPath, 'r');
                fgetcsv($handle); // Skip header
                while (($row = fgetcsv($handle)) !== false) {
                    $alumni_indonesia_count += (int) ($row[1] ?? 0); // population column
                }
                fclose($handle);
            }

            // Total alumni worldwide (from countries table)
            $alumni_worldwide_count = DB::table('countries')->sum('pop');

            // Count alumni with empty negara field
            $empty_negara_count = DB::table('mahasiswas')
                ->where(function ($q) {
                    $q->whereNull('negara')->orWhere('negara', '');
                })
                ->count();

            return compact('top_5', 'top_5_country', 'total_student', 'verified_student', 'unverified_student', 'hired_student', 'department_count', 'not_completed', 'news_published', 'event_hosted', 'success_story', 'open_career', 'department', 'empty_kota_count', 'alumni_indonesia_count', 'alumni_worldwide_count', 'empty_negara_count');
        });

        return view('app.pages.admin.statistik.overview', $stats);
    }

    public function allcity()
    {
        $top_5 = $this->getCityRank();

        return view('app.pages.admin.statistik.allcity', compact('top_5'));
    }

    public function allcountry()
    {
        $top_5 = DB::table('countries')->where('pop', '>', 0)->orderBy('pop', 'desc')->get();

        return view('app.pages.admin.statistik.allcountry', compact('top_5'));
    }

    public function analyze()
    {
        $cities = $this->getCity();

        // For country begin

        $x = DB::table('mahasiswas')->select('negara', DB::raw('count(*) as count'))->whereNotNull('negara')->groupBy('negara')->get();

        DB::table('countries')->update(['pop' => 0]);
        foreach ($x as $value) {
            DB::table('countries')->where('name', $value->negara)->update(['pop' => $value->count]);
        }

        $countries = DB::table('countries')->get();

        $countriesCSV = $countries->map(function ($city) {
            return $city->name . ',' . $city->code . ',' . $city->pop;
        })->implode("\n");

        $countriesCSV = "name,code,pop\n" . $countriesCSV;

        $path = 'data/WORLD.csv';
        file_put_contents($path, $countriesCSV);

        // End for country

        $mahasiswa = [];

        // Only use kota column - no fuzzy matching from alamat to avoid false positives
        $alamats = DB::table('mahasiswas')->select('id', 'kota')->get();
        $population = [];

        foreach ($alamats as $alamat) {
            // Only process if kota column is filled (not empty, null, or loading)
            $kota = trim($alamat->kota ?? '');
            if (strlen($kota) > 0 && stripos($kota, 'Loading') === false) {
                $city_id = $this->getCityID($cities, $kota, true);
            } else {
                // Skip records without valid kota - no fuzzy matching
                $city_id = null;
            }

            if ($city_id !== null) {
                if (!isset($mahasiswa[$city_id])) {
                    $mahasiswa[$city_id] = [];
                }
                array_push($mahasiswa[$city_id], $alamat->id);
            }

            $population[] = $city_id;
        }

        $cities = $cities->map(function ($city) use ($population) {
            $city['population'] = collect($population)->filter(function ($item) use ($city) {
                return $item == $city['id'];
            })->count();
            return $city;
        });

        $citiesCSV = $cities->map(function ($city) use ($mahasiswa) {
            return $city['id'] . ',' . $city['population'] . ',' . join("-", $mahasiswa[$city['id']] ?? []);
        })->implode("\n");

        $citiesCSV = "id,population,mahasiswa\n" . $citiesCSV;

        $path = 'data/IDN.csv';
        file_put_contents($path, $citiesCSV);

        Cache::forget('admin_statistik_dashboard');

        return redirect()->route('app.admin.statistik.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    private function getCity()
    {
        $idn = json_decode(file_get_contents("data/IDN.json"));
        return collect($idn->objects->IDN->geometries)->map(function ($city) {
            return [
                'id' => $city->properties->ID_2,
                'city' => $city->properties->NAME_2,
                'province' => strtolower($city->properties->NAME_1),
            ];
        });
    }

    private function getCityID($cities, $alamat, $exact = false)
    {
        if ($exact) {
            $cityID = $cities->filter(function ($city) use ($alamat) {
                return $alamat == $city['city'];
            })->pluck('id')->first();
        } else {
            $cityID = $cities->filter(function ($city) use ($alamat) {
                return strpos(strtolower($alamat), strtolower($city['city'])) !== false;
            })->pluck('id')->first();
        }

        return $cityID;
    }

    private function getCityRank($limit = false)
    {
        $cities = $this->getCity();
        $data = file_get_contents("data/IDN.csv");

        $data = explode("\n", $data);
        $data = array_map(function ($data) use ($cities) {
            $data = explode(',', $data);
            return [
                'id' => $data[0],
                'population' => $data[1]
            ];
        }, $data);

        unset($data[0]);

        $data = collect($data)
            ->filter(function ($city) {
                return (int) $city['population'] > 0;
            })
            ->sortByDesc('population');
        if ($limit) $data = $data->take($limit);
        $data = $data->toArray();

        $data = collect(array_values($data));

        $data = $data->map(function ($city) use ($cities) {
            return [
                'id' => (int) $city['id'],
                'city' => ucwords($cities->where('id', $city['id'])->pluck('city')->first()),
                'province' => ucwords($cities->where('id', $city['id'])->pluck('province')->first()),
                'population' => (int) $city['population']
            ];
        });

        return $data;
    }
}
