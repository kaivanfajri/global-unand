<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\NewsModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
	public function index()
	{


		$data['news'] = DB::table('tb_news')
			->leftjoin('tb_user', 'tb_news.user_id', '=', 'tb_user.id')
            ->orderBy('tb_news.news_id', 'desc')
			->get();
		return view('page.news.index', $data);
	}

	public function indexhome()
	{

		// $beritaslide1 = DB::table('tb_news')->orderBy('news_id', 'desc')->limit(4)->where('ispublish', 1)->get();
		// $beritaslide2 = DB::table('tb_news')->orderBy('news_id', 'desc')->limit(4)->where('ispublish', 1)->skip(4)->get();
		// $beritas = DB::table('tb_news')->orderBy('news_id', 'desc')->limit(4)->where('ispublish', 1)->paginate(4);

        $page = $_GET['page'] ?? 1;
        $per_page = 4;

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=wcu', [
            'verify' => false
        ]);
        $output = collect(json_decode($response->getBody()->getContents())->data);
        $total_beritas = $output->count();
        $beritas = $output->skip($per_page*($page-1))->take($per_page);

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=wcu&popular', [
            'verify' => false
        ]);
        $output = collect(json_decode($response->getBody()->getContents())->data);
        $news_populer = $output->take(5);

		$data = [
			// 'beritaslide1' => $beritaslide1,
			// 'beritaslide2' => $beritaslide2,
			'beritas' => $beritas,
            'page' => $page,
            'total_beritas' => $total_beritas,
            'news_populer' => $news_populer,
            'per_page' => $per_page
		];

		// $data['news_populer'] = DB::table('tb_news')
		// 	->where('ispublish', 1)
		// 	->orderBy('view', 'DESC')
		// 	->skip(0)
		// 	->take(5)
		// 	->get();
		return view('landing_page.news', $data);

		// $data['news'] = DB::table('tb_news')
		// 	->where('ispublish', 1)
		// 	->get();

		// return view('landing_page.news', $data);
	}

	public function detailberita($id)
	{

		$update = NewsModel::where('news_id', $id)
			->increment('view');

		$data['news'] = DB::table('tb_news')
			->leftjoin('tb_user', 'tb_news.user_id', '=', 'tb_user.id')
			->where('news_id', $id)->first();
		$data['news_populer'] = DB::table('tb_news')
			->orderBy('view', 'DESC')
			->skip(0)
			->take(5)
			->get();

		return view('landing_page.detailberita', $data);
	}

	public function input()
	{
		$data['news'] = DB::table('tb_news')->get();
		return view('page.news.add', $data);
	}

	public function simpan(Request $r)
	{
		$validator = Validator::make($r->all(), [
			'title' => 'required',
			'content' => 'required',
			'date' => 'required',
			'thumbnail' => 'required|image|max:4096',

		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		$file = $r->file('thumbnail');
		$fileName = $file->getClientOriginalName();
		$file->move('gambar/news/', $fileName);
		$user = Auth::user()->id;

		$simpan = NewsModel::insert([
			'user_id' => $user,
			'title' => $r->title,
			'content' => $r->content,
			'view' => 0,
			'thumbnail' => $fileName,
			'date' => $r->date,
			'ispublish' => 1,
			'created_at' => NOW()

		]);

		if ($simpan == TRUE) {
			return redirect()->route('news')->with('success', 'Data Berhasil Disimpan');
		} else {
			return redirect()->route('addnews')->with('error', 'Data Gagal Disimpan');
		}
	}



	public function edit($id)
	{
		$data['news'] = DB::table('tb_news')->where('news_id', $id)->first();

		return view('page.news.update', $data);
	}
	public function update(Request $r, $id)
	{
		$validator = Validator::make($r->all(), [
			'title' => 'required',
			'content' => 'required',
			'date' => 'required',
			'status' => 'required',
		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}
		$file = $r->file('thumbnail');
		if ($file) {
			$fileName = $file->getClientOriginalName();
			$file->move('gambar/news/', $fileName);
		}
		$user = Auth::user()->id;

		if ($file) {
			$simpan = NewsModel::where('news_id', $id)->update([
				'user_id' => $user,
				'title' => $r->title,
				'content' => $r->content,
				'thumbnail' => $fileName,
				'date' => $r->date,
				'ispublish' => $r->status,
				'updated_at' => NOW()
			]);
		} else {
			$simpan = NewsModel::where('news_id', $id)->update([
				'user_id' => $user,
				'title' => $r->title,
				'content' => $r->content,
				'view' => $r->view,
				'date' => $r->date,
				'ispublish' => $r->status,
				'updated_at' => NOW()
			]);
		}
		if ($simpan == TRUE) {
			return redirect()->route('news')->with('success', 'Data Berhasil Update');
		} else {
			return redirect()->back()->with('error', 'Data Gagal Update');
		}
	}


	public function hapus($id)
	{
		$hapus = DB::table('tb_news')->where('news_id', $id)->delete();
		if ($hapus == TRUE) {
			return response()->json(['success' => 'Data Berhasil Dihapus']);
		} else {
			return response()->json('error', 'Data Gagal Dihapus');
		}
	}

	public function add_news()
	{
		$data['news'] = DB::table('tb_news')->get();
		return view('landing_page.add_news', $data);
	}

	public function simpan_news(Request $r)
	{
		$validator = Validator::make($r->all(), [
			'title' => 'required',
			'content' => 'required',
			'date' => 'required',
			'thumbnail' => 'required|image|max:4096',

		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		$file = $r->file('thumbnail');
		$fileName = $file->getClientOriginalName();
		$file->move('gambar/news/', $fileName);


		$simpan = NewsModel::insert([
			'user_id' => 0,
			'title' => $r->title,
			'content' => $r->content,
			'view' => 0,
			'thumbnail' => $fileName,
			'date' => $r->date,
			'ispublish' => 0,
			'created_at' => NOW()

		]);

		if ($simpan == TRUE) {
			return redirect()->route('news_lp')->with('success', 'Data Berhasil Disimpan');
		} else {
			return redirect()->route('news_lp')->with('error', 'Data Gagal Disimpan');
		}
	}
}
