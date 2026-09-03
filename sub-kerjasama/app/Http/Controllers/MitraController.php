<?php

namespace App\Http\Controllers;

use App\Exports\MapExportPartner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\MitraModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;


class MitraController extends Controller
{
    public function index()
    {
        $data['mitra'] = DB::table('tb_mitra')
            ->leftJoin('tb_kriteriamitra', 'tb_kriteriamitra.id', '=', 'tb_mitra.kriteriamitra_id')
            ->leftJoin('tb_negara', 'tb_negara.id', '=', 'tb_mitra.negara_id')
            ->select('tb_mitra.*', 'tb_kriteriamitra.klasifikasimitra', 'tb_negara.negara')
            ->get();
        return view('page.mitra.index', $data);
    }

    public function input()
    {
        $data['kriteriamitra'] = DB::table('tb_kriteriamitra')->get();
        $data['negara'] = DB::table('tb_negara')->get();
        return view('page.mitra.add', $data);
    }

    public function simpan(Request $r)
    {
        $validator = Validator::make($r->all(), [
            'nama' => 'required',
            'alamat' => 'required',
            'telp' => 'required',
            'website' => 'required',
            'kriteriamitra_id' => 'required',
            'negara_id' => 'required',
            'email' => 'required',
            'logo' => 'required|mimes:jpg,jpeg,png,bmp,tiff |max:4096'
        ],[
            'nama.required' => 'Nama wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'telp.required' => 'Telpon wajib diisi',
            'website.required' => 'Website wajib diisi',
            'kriteriamitra_id.required' => 'Kriteria wajib diisi',
            'negara_id.required' => 'Negara wajib diisi',
            'email.required' => 'Email wajib diisi',
            'logo.required' => 'Logo wajib diisi.',
            'logo.mimes' => 'Logo harus berupa file dengan format: jpg, jpeg, png, bmp, atau tiff.',
            'logo.max' => 'Ukuran logo tidak boleh lebih dari 4MB.',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('logo');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('gambar/mitra/logo/', $fileName);
        }


        $simpan = MitraModel::insert([
            'nama' => $r->nama,
            'alamat' => $r->alamat,
            'telp' => $r->telp,
            'website' => $r->website,
            'kriteriamitra_id' => $r->kriteriamitra_id,
            'negara_id' => $r->negara_id,
            'email' => $r->email,
            'logo' => $fileName ?? '-',
            // 'created_at' => NOW()

        ]);

        if ($simpan == TRUE) {
            return redirect()->route('mitra')->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->route('addmitra')->with('error', 'Data Gagal Disimpan');
        }
    }



    public function edit($id)
    {
        $data['mitra'] = DB::table('tb_mitra')->where('id', $id)->first();
        $data['kriteriamitra'] = DB::table('tb_kriteriamitra')->get();
        $data['negara'] = DB::table('tb_negara')->get();
        $data['selectedkriteriamitra'] = DB::table('tb_kriteriamitra')->where('id', $data['mitra']->kriteriamitra_id)->first();
        $data['selectednegara'] = DB::table('tb_negara')->where('id', $data['mitra']->negara_id)->first();
        return view('page.mitra.update', $data);
    }
    public function update(Request $r, $id)
    {
        $validator = Validator::make($r->all(), [
            'nama' => 'required',
            'alamat' => 'required',
            'telp' => 'required',
            'website' => 'required',
            'kriteriamitra_id' => 'required',
            'negara_id' => 'required',
            'email' => 'required',

        ],[
            'nama.required' => 'Nama wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'telp.required' => 'Telpon wajib diisi',
            'website.required' => 'Website wajib diisi',
            'kriteriamitra_id.required' => 'Kriteria wajib diisi',
            'negara_id.required' => 'Negara wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $r->file('logo');
        if ($file) {
            $fileName = $file->getClientOriginalName();
            $file->move('gambar/mitra/logo/', $fileName);
        }

        if ($file) {

            $simpan = MitraModel::where('id', $id)->update([
                'nama' => $r->nama,
                'alamat' => $r->alamat,
                'telp' => $r->telp,
                'website' => $r->website,
                'kriteriamitra_id' => $r->kriteriamitra_id,
                'negara_id' => $r->negara_id,
                'email' => $r->email,
                'logo' => $fileName ?? '-',
                // 'updated_at' => NOW()
            ]);
        } else {
            $simpan = MitraModel::where('id', $id)->update([
                'nama' => $r->nama,
                'alamat' => $r->alamat,
                'telp' => $r->telp,
                'website' => $r->website,
                'kriteriamitra_id' => $r->kriteriamitra_id,
                'negara_id' => $r->negara_id,
                'email' => $r->email,
                // 'updated_at' => NOW()
            ]);
        }

        if ($simpan == TRUE) {
            return redirect()->route('mitra')->with('success', 'Data Berhasil Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Update');
        }
    }


    public function hapus($id)
    {
        $hapus = DB::table('tb_mitra')->where('id', $id)->delete();
        if ($hapus == TRUE) {
            return response()->json(['success' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json('error', 'Data Gagal Dihapus');
        }
    }

    public function analytics_mitra()
    {
        // Get all country data
        $negara = DB::table('tb_negara')->get();

        // Get all mitra
        $mitra = DB::table('tb_mitra')
            ->select('negara_id', DB::raw('count(*) as total'))
            ->groupBy('negara_id')
            ->get();

        // Parse to array for chart
        $result = [];
        foreach ($negara as $key => $value) {
            $result[$key]['name'] = $value->negara;
            $result[$key]['code'] = $this->getCountryCode($value->negara);
            $result[$key]['pop'] = 0;

            foreach ($mitra as $key2 => $value2) {
                if ($value->id == $value2->negara_id) {
                    $result[$key]['pop'] = $value2->total;
                }
            }
        }

        // Remove all
        DB::transaction(function () use ($result) {
            DB::table('map_partners')->delete();

            // Insert new data
            foreach ($result as $key => $value) {
                DB::table('map_partners')->insert($value);
            }
        });


        // Export to CSV
        Excel::store(new MapExportPartner(), public_path() . "/data/partner_population.csv", null, \Maatwebsite\Excel\Excel::CSV);

        return redirect()->back()->with('success', 'Data Berhasil Disimpan');
    }

    public function sync_mitra()
    {
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://sikerma.unand.ac.id/api/getMitra.php?apiKey='.env('APIKEY_SIKERMA'), [ 'verify' => false ]);
        $output = $response->getBody()->getContents();
        $data = collect(json_decode($output)->data)->map(function ($item) {
            $item->klasifikasimitra = trim($item->klasifikasimitra);
            return $item;
        });

        $kriteriamitra = DB::table('tb_kriteriamitra')->get()->map(function ($item) {
            $item->klasifikasimitra = trim($item->klasifikasimitra);
            return $item;
        });
        $negara = DB::table('tb_negara')->get();

        $changes = 0;

        foreach ($data as $key => $value) {
            $kriteriamitra_id = $kriteriamitra->where('klasifikasimitra', $value->klasifikasimitra)->first()->id ?? null;
            $negara_id = $negara->where('negara', $value->negara)->first()->id ?? null;

            $data = [
                'id' => $value->id,
                'nama' => $value->nama,
                'klasifikasi' => $value->klasifikasi,
                'alamat' => $value->alamat,
                'telp' => $value->telp,
                'website' => $value->website,
                'kriteriamitra_id' => $kriteriamitra_id,
                'negara_id' => $negara_id,
                'email' => $value->email,
            ];

            $x = DB::table('tb_mitra')->insertOrIgnore($data);
            if ($x) {
                $changes++;
            }
        }

        return redirect()->back()->with('success', $changes.' data berhasil disimpan!');
    }

    private function getCountryCode($country)
    {
        $kode = [
            "Afghanistan" => "AFG",
            "Åland Islands" => "ALA",
            "Albania" => "ALB",
            "Algeria" => "DZA",
            "American Samoa" => "ASM",
            "Andorra" => "AND",
            "Angola" => "AGO",
            "Anguilla" => "AIA",
            "Antarctica" => "ATA",
            "Antigua and Barbuda" => "ATG",
            "Argentina" => "ARG",
            "Armenia" => "ARM",
            "Aruba" => "ABW",
            "Australia" => "AUS",
            "Austria" => "AUT",
            "Azerbaijan" => "AZE",
            "Bahamas" => "BHS",
            "Bahrain" => "BHR",
            "Bangladesh" => "BGD",
            "Barbados" => "BRB",
            "Belarus" => "BLR",
            "Belgium" => "BEL",
            "Belize" => "BLZ",
            "Benin" => "BEN",
            "Bermuda" => "BMU",
            "Bhutan" => "BTN",
            "Bolivia" => "BOL",
            "Bosnia and Herzegovina" => "BIH",
            "Botswana" => "BWA",
            "Bouvet Island" => "BVT",
            "Brazil" => "BRA",
            "British Indian Ocean Territory" => "IOT",
            "British Virgin Islands" => "VGB",
            "Brunei Darussalam" => "BRN",
            "Bulgaria" => "BGR",
            "Burkina Faso" => "BFA",
            "Burma" => "MMR",
            "Burundi" => "BDI",
            "Cambodia" => "KHM",
            "Cameroon" => "CMR",
            "Canada" => "CAN",
            "Cape Verde" => "CPV",
            "Cayman Islands" => "CYM",
            "Central African Republic" => "CAF",
            "Chad" => "TCD",
            "Chile" => "CHL",
            "China" => "CHN",
            "Christmas Island" => "CXR",
            "Cocos (Keeling) Islands" => "CCK",
            "Colombia" => "COL",
            "Comoros" => "COM",
            "Congo" => "COG",
            "Congo (Democratic Republic of the)" => "COD",
            "Cook Islands" => "COK",
            "Costa Rica" => "CRI",
            "Cote d'Ivoire" => "CIV",
            "Croatia" => "HRV",
            "Cuba" => "CUB",
            "Cyprus" => "CYP",
            "Czech Republic" => "CZE",
            "Denmark" => "DNK",
            "Djibouti" => "DJI",
            "Dominica" => "DMA",
            "Dominican Republic" => "DOM",
            "Ecuador" => "ECU",
            "Egypt" => "EGY",
            "El Salvador" => "SLV",
            "Equatorial Guinea" => "GNQ",
            "Eritrea" => "ERI",
            "Estonia" => "EST",
            "Ethiopia" => "ETH",
            "Falkland Islands (Malvinas)" => "FLK",
            "Faroe Islands" => "FRO",
            "Fiji" => "FJI",
            "Finland" => "FIN",
            "France" => "FRA",
            "French Guiana" => "GUF",
            "French Polynesia" => "PYF",
            "French Southern and Antarctic Lands" => "ATF",
            "Gabon" => "GAB",
            "Gambia" => "GMB",
            "Georgia" => "GEO",
            "Germany" => "DEU",
            "Ghana" => "GHA",
            "Gibraltar" => "GIB",
            "Greece" => "GRC",
            "Greenland" => "GRL",
            "Grenada" => "GRD",
            "Guadeloupe" => "GLP",
            "Guam" => "GUM",
            "Guatemala" => "GTM",
            "Guernsey" => "GGY",
            "Guinea" => "GIN",
            "Guinea-Bissau" => "GNB",
            "Guyana" => "GUY",
            "Haiti" => "HTI",
            "Heard Island and McDonald Islands" => "HMD",
            "Holy See (Vatican City)" => "VAT",
            "Honduras" => "HND",
            "Hong Kong" => "HKG",
            "Hungary" => "HUN",
            "Iceland" => "ISL",
            "India" => "IND",
            "Indonesia" => "IDN",
            "Iran (Islamic Republic of)" => "IRN",
            "Iraq" => "IRQ",
            "Ireland" => "IRL",
            "Isle of Man" => "IMN",
            "Israel" => "ISR",
            "Italy" => "ITA",
            "Jamaica" => "JAM",
            "Japan" => "JPN",
            "Jersey" => "JEY",
            "Jordan" => "JOR",
            "Kazakhstan" => "KAZ",
            "Kenya" => "KEN",
            "Kiribati" => "KIR",
            "Kuwait" => "KWT",
            "Kyrgyzstan" => "KGZ",
            "Lao People's Democratic Republic" => "LAO",
            "Latvia" => "LVA",
            "Lebanon" => "LBN",
            "Lesotho" => "LSO",
            "Liberia" => "LBR",
            "Libyan Arab Jamahiriya" => "LBY",
            "Liechtenstein" => "LIE",
            "Lithuania" => "LTU",
            "Luxembourg" => "LUX",
            "Macau" => "MAC",
            "Macedonia (The former Yugoslav Republic of)" => "MKD",
            "Madagascar" => "MDG",
            "Malawi" => "MWI",
            "Malaysia" => "MYS",
            "Maldives" => "MDV",
            "Mali" => "MLI",
            "Malta" => "MLT",
            "Marshall Islands" => "MHL",
            "Martinique" => "MTQ",
            "Mauritania" => "MRT",
            "Mauritius" => "MUS",
            "Mayotte" => "MYT",
            "Mexico" => "MEX",
            "Micronesia (Federated States of)" => "FSM",
            "Monaco" => "MCO",
            "Mongolia" => "MNG",
            "Montenegro" => "MNE",
            "Montserrat" => "MSR",
            "Morocco" => "MAR",
            "Mozambique" => "MOZ",
            "Namibia" => "NAM",
            "Nauru" => "NRU",
            "Nepal" => "NPL",
            "Netherlands" => "NLD",
            "Netherlands Antilles" => "ANT",
            "New Caledonia" => "NCL",
            "New Zealand" => "NZL",
            "Nicaragua" => "NIC",
            "Niger" => "NER",
            "Nigeria" => "NGA",
            "Niue" => "NIU",
            "Norfolk Island" => "NFK",
            "North Korea" => "PRK",
            "Northern Mariana Islands" => "MNP",
            "Norway" => "NOR",
            "Oman" => "OMN",
            "Pakistan" => "PAK",
            "Palau" => "PLW",
            "Palestine" => "PSE",
            "Panama" => "PAN",
            "Papua New Guinea" => "PNG",
            "Paraguay" => "PRY",
            "Peru" => "PER",
            "Philippines" => "PHL",
            "Pitcairn Islands" => "PCN",
            "Poland" => "POL",
            "Portugal" => "PRT",
            "Puerto Rico" => "PRI",
            "Qatar" => "QAT",
            "Republic of Moldova" => "MDA",
            "Reunion" => "REU",
            "Romania" => "ROU",
            "Russia" => "RUS",
            "Rwanda" => "RWA",
            "Saint Barthelemy" => "BLM",
            "Saint Helena" => "SHN",
            "Saint Kitts and Nevis" => "KNA",
            "Saint Lucia" => "LCA",
            "Saint Martin" => "MAF",
            "Saint Pierre and Miquelon" => "SPM",
            "Saint Vincent and the Grenadines" => "VCT",
            "Samoa" => "WSM",
            "San Marino" => "SMR",
            "Sao Tome and Principe" => "STP",
            "Saudi Arabia" => "SAU",
            "Senegal" => "SEN",
            "Serbia" => "SRB",
            "Seychelles" => "SYC",
            "Sierra Leone" => "SLE",
            "Singapore" => "SGP",
            "Slovakia" => "SVK",
            "Slovenia" => "SVN",
            "Solomon Islands" => "SLB",
            "Somalia" => "SOM",
            "South Africa" => "ZAF",
            "South Georgia South Sandwich Islands" => "SGS",
            "South Korea" => "KOR",
            "Spain" => "ESP",
            "Sri Lanka" => "LKA",
            "Sudan" => "SDN",
            "Suriname" => "SUR",
            "Svalbard" => "SJM",
            "Swaziland" => "SWZ",
            "Sweden" => "SWE",
            "Switzerland" => "CHE",
            "Syrian Arab Republic" => "SYR",
            "Taiwan" => "TWN",
            "Tajikistan" => "TJK",
            "Thailand" => "THA",
            "Timor-Leste" => "TLS",
            "Togo" => "TGO",
            "Tokelau" => "TKL",
            "Tonga" => "TON",
            "Trinidad and Tobago" => "TTO",
            "Tunisia" => "TUN",
            "Turkey" => "TUR",
            "Turkmenistan" => "TKM",
            "Turks and Caicos Islands" => "TCA",
            "Tuvalu" => "TUV",
            "Uganda" => "UGA",
            "Ukraine" => "UKR",
            "United Arab Emirates" => "ARE",
            "United Kingdom" => "GBR",
            "United Republic of Tanzania" => "TZA",
            "United States" => "USA",
            "United States Minor Outlying Islands" => "UMI",
            "United States Virgin Islands" => "VIR",
            "Uruguay" => "URY",
            "Uzbekistan" => "UZB",
            "Vanuatu" => "VUT",
            "Venezuela" => "VEN",
            "Viet Nam" => "VNM",
            "Wallis and Futuna Islands" => "WLF",
            "Western Sahara" => "ESH",
            "Yemen" => "YEM",
            "Zambia" => "ZMB",
            "Zimbabwe" => "ZWE",

        ];

        return $kode[$country];
    }
}
