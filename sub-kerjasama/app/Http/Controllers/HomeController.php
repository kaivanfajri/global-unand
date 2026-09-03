<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\StatisticModel;



class HomeController extends Controller
{

	public function index()
	{

		$tgl = NOW();
		$data['news'] = DB::table('tb_news')
			->select(DB::Raw('SUM(view) as total_view'))
			// ->where('updated_at',$tgl)
			->first();

		$data['pages'] = DB::table('tb_pages')
			->select(DB::Raw('SUM(view) as total_pages'))
			// ->where('updated_at',$tgl)
			->first();

		$data['rangkingtop'] = DB::table('tb_rangking')
			->orderBy('rangking', 'ASC')
			->first();

		$data['rangking'] = DB::table('tb_rangking')
			->orderBy('rangking', 'DESC')
			->first();

		$data['tahun'] = date('Y');

		$data['expired'] = DB::table('tb_kerjasama')
			->whereBetween('tglberakhir', [now(), now()->addDays(30)])
			->where('statuskerjasama', 1)
			->get();

		return view('page.home', $data);
	}
	public function indexhome()
	{

		$ip_user = $_SERVER['REMOTE_ADDR'];

		$simpan = StatisticModel::insertOrIgnore([
			'ip' => $ip_user,
			'date' => NOW(),
			'created_at' => NOW()
		]);

		$data['partners'] = DB::table('tb_mitra')
            ->select('negara', DB::raw('count(*) as total'))
            ->join('tb_negara', 'tb_mitra.negara_id', '=', 'tb_negara.id')
            ->groupBy('negara_id')
            ->take(5)
            ->get();

		$data['mitra'] = DB::table('tb_mitra')
			->join('tb_kriteriamitra', 'tb_mitra.kriteriamitra_id', '=', 'tb_kriteriamitra.id')
			->whereNotNull('tb_mitra.logo')
			->where('tb_mitra.logo', '!=', '')
			->select('tb_kriteriamitra.klasifikasimitra', 'tb_mitra.*')
			->get()
			->groupBy('klasifikasimitra');
		$data['slider'] = DB::table('tb_slider')->get();
		$data['aboutus'] = DB::table('tb_tentangkami')->first();
		$data['mitra_dn'] = DB::table('tb_mitra')->where('negara_id', 1)->count();
		$data['mitra_ln'] = DB::table('tb_mitra')->where('negara_id', '!=', 1)->count();
		$data['kriteria'] = DB::table('tb_kriteriamitra')->get();

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=kerjasama', [
            'verify' => false
        ]);
        $output = $response->getBody()->getContents();
        $data['news'] = collect(json_decode($output)->data)->take(4);

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=kerjasama&popular', [
            'verify' => false
        ]);
        $output = $response->getBody()->getContents();
        $data['news_populer'] = collect(json_decode($output)->data)->take(5);

		// $data['news'] = DB::table('tb_news')->orderBy('news_id', 'desc')->where('ispublish', 1)->paginate(4);
		// $data['news_populer'] = DB::table('tb_news')->where('ispublish', 1)->orderBy('view', 'DESC')->skip(0)->take(5)->get();

		return view('landing_page.home', $data);
	}
}
