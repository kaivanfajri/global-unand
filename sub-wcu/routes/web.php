<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
	LoginController,
	HomeController,
	NavbarController,
	SliderController,
	SettingController,
	DownloadController,
	FaqController,
	NewsController,
	PagesController,
	VisiMisiController,
	WCUController,
	RangkingController,
	StudyController,
	InternasionalController,
	PartnersController,
	GlobalController,
	VisitingController,
	EventController,
	EquityController,
	CountryController,
	DosenController,
	expertController,
	GoldProfileController,
	ResearchController,
	FakultasController,
    JurusanController,
    KerjasamaController,
    MapStatsController,
};

use App\Models\ResearchKategori;
use Maatwebsite\Excel\Row;

Route::prefix("sub-wcu")->group(function () {

	Route::prefix('wcu')->group(function () {
		Route::group(['middleware' => ['guest:adminapp']], function () {
			Route::get('/', [LoginController::class, 'index'])->name('login');
			Route::post('aksi-login', [LoginController::class, 'aksilogin'])->name('aksi-login');
		});

		Route::group(['middleware' => ['auth:adminapp']], function () {
			// home
			Route::get('home', [HomeController::class, 'index'])->name('home');
			// Route::get('/',function(){
			// 	return redirect('wcu/home');
			// })->name('home');

			// navbar
			Route::get('navbar', [NavbarController::class, 'index'])->name('navbar');
			Route::get('addnavbar', [NavbarController::class, 'input'])->name('addnavbar');
			Route::post('simpannavbar', [NavbarController::class, 'simpan'])->name('simpannavbar');
			Route::get('updatenavbar/{id}', [NavbarController::class, 'edit'])->name('updatenavbar');
			Route::post('editnavbar/{id}', [NavbarController::class, 'update'])->name('editnavbar');
			Route::post('deletenavbar/{id}', [NavbarController::class, 'hapus'])->name('deletenavbar');

			// slider
			Route::get('slider', [SliderController::class, 'index'])->name('slider');
			Route::get('addslider', [SliderController::class, 'input'])->name('addslider');
			Route::post('simpanslider', [SliderController::class, 'simpan'])->name('simpanslider');
			Route::get('updateslider/{id}', [SliderController::class, 'edit'])->name('updateslider');
			Route::post('editslider/{id}', [SliderController::class, 'update'])->name('editslider');
			Route::post('deleteslider/{id}', [SliderController::class, 'hapus'])->name('deleteslider');

            // Statistik Map
            Route::get('mapstats', [MapStatsController::class, 'mapstats'])->name('mapstats');
            Route::post('mapstats/upload', [MapStatsController::class, 'upload'])->name('mapstats.upload');

			// rangking
			Route::get('rangking', [RangkingController::class, 'index'])->name('rangking');
			Route::get('addrangking', [RangkingController::class, 'input'])->name('addrangking');
			Route::post('simpanrangking', [RangkingController::class, 'simpan'])->name('simpanrangking');
			Route::get('updaterangking/{id}', [RangkingController::class, 'edit'])->name('updaterangking');
			Route::post('editrangking/{id}', [RangkingController::class, 'update'])->name('editrangking');
			Route::post('deleterangking/{id}', [RangkingController::class, 'hapus'])->name('deleterangking');

			// study
			Route::get('study', [StudyController::class, 'index'])->name('study');
			Route::get('addstudy', [StudyController::class, 'input'])->name('addstudy');
			Route::post('simpanstudy', [StudyController::class, 'simpan'])->name('simpanstudy');
			Route::get('updatestudy/{id}', [StudyController::class, 'edit'])->name('updatestudy');
			Route::post('editstudy/{id}', [StudyController::class, 'update'])->name('editstudy');
			Route::post('deletestudy/{id}', [StudyController::class, 'hapus'])->name('deletestudy');

			// internasional
			Route::get('internasional', [InternasionalController::class, 'index'])->name('internasional');
			Route::get('addinternasional', [InternasionalController::class, 'input'])->name('addinternasional');
			Route::post('simpaninternasional', [InternasionalController::class, 'simpan'])->name('simpaninternasional');
			Route::get('updateinternasional/{id}', [InternasionalController::class, 'edit'])->name('updateinternasional');
			Route::post('editinternasional/{id}', [InternasionalController::class, 'update'])->name('editinternasional');
			Route::post('deleteinternasional/{id}', [InternasionalController::class, 'hapus'])->name('deleteinternasional');

			// partners
			Route::get('partners', [PartnersController::class, 'index'])->name('partners');
			Route::get('addpartners', [PartnersController::class, 'input'])->name('addpartners');
			Route::post('simpanpartners', [PartnersController::class, 'simpan'])->name('simpanpartners');
			Route::get('updatepartners/{id}', [PartnersController::class, 'edit'])->name('updatepartners');
			Route::post('editpartners/{id}', [PartnersController::class, 'update'])->name('editpartners');
			Route::post('deletepartners/{id}', [PartnersController::class, 'hapus'])->name('deletepartners');

			// global
			Route::get('global', [GlobalController::class, 'index'])->name('global');
			Route::get('addglobal', [GlobalController::class, 'input'])->name('addglobal');
			Route::post('simpanglobal', [GlobalController::class, 'simpan'])->name('simpanglobal');
			Route::get('updateglobal/{id}', [GlobalController::class, 'edit'])->name('updateglobal');
			Route::post('editglobal/{id}', [GlobalController::class, 'update'])->name('editglobal');
			Route::post('deleteglobal/{id}', [GlobalController::class, 'hapus'])->name('deleteglobal');

			// country
			Route::get('country', [CountryController::class, 'index'])->name('country');
			Route::get('addcountry', [CountryController::class, 'input'])->name('addcountry');
			Route::post('simpancountry', [CountryController::class, 'simpan'])->name('simpancountry');
			Route::get('updatecountry/{id}', [CountryController::class, 'edit'])->name('updatecountry');
			Route::post('editcountry/{id}', [CountryController::class, 'update'])->name('editcountry');
			Route::post('deletecountry/{id}', [CountryController::class, 'hapus'])->name('deletecountry');

			// download
			Route::get('download', [DownloadController::class, 'index'])->name('download');
			Route::get('adddownload', [DownloadController::class, 'input'])->name('adddownload');
			Route::post('simpandownload', [DownloadController::class, 'simpan'])->name('simpandownload');
			Route::get('updatedownload/{id}', [DownloadController::class, 'edit'])->name('updatedownload');
			Route::post('editdownload/{id}', [DownloadController::class, 'update'])->name('editdownload');
			Route::post('deletedownload/{id}', [DownloadController::class, 'hapus'])->name('deletedownload');

			// faq
			Route::get('faq', [FaqController::class, 'index'])->name('faq');
			Route::get('addfaq', [FaqController::class, 'input'])->name('addfaq');
			Route::post('simpanfaq', [FaqController::class, 'simpan'])->name('simpanfaq');
			Route::get('updatefaq/{id}', [FaqController::class, 'edit'])->name('updatefaq');
			Route::post('editfaq/{id}', [FaqController::class, 'update'])->name('editfaq');
			Route::post('deletefaq/{id}', [FaqController::class, 'hapus'])->name('deletefaq');

			// news
			// Route::get('news', [NewsController::class, 'index'])->name('news');
			// Route::get('addnews', [NewsController::class, 'input'])->name('addnews');
			// Route::post('simpannews', [NewsController::class, 'simpan'])->name('simpannews');
			// Route::get('updatenews/{id}', [NewsController::class, 'edit'])->name('updatenews');
			// Route::post('editnews/{id}', [NewsController::class, 'update'])->name('editnews');
			// Route::post('deletenews/{id}', [NewsController::class, 'hapus'])->name('deletenews');

			// event
			Route::get('event', [EventController::class, 'index'])->name('event');
			Route::get('addevent', [EventController::class, 'input'])->name('addevent');
			Route::post('simpanevent', [EventController::class, 'simpan'])->name('simpanevent');
			Route::get('updateevent/{id}', [EventController::class, 'edit'])->name('updateevent');
			Route::post('editevent/{id}', [EventController::class, 'update'])->name('editevent');
			Route::post('deleteevent/{id}', [EventController::class, 'hapus'])->name('deleteevent');

			// pages
			Route::get('pages', [PagesController::class, 'index'])->name('pages');
			Route::get('addpages', [PagesController::class, 'input'])->name('addpages');
			Route::post('simpanpages', [PagesController::class, 'simpan'])->name('simpanpages');
			Route::get('updatepages/{id}', [PagesController::class, 'edit'])->name('updatepages');
			Route::post('editpages/{id}', [PagesController::class, 'update'])->name('editpages');
			Route::post('deletepages/{id}', [PagesController::class, 'hapus'])->name('deletepages');

			// equity
			Route::get('equity', [EquityController::class, 'index'])->name('equity');
			Route::get('addequity', [EquityController::class, 'input'])->name('addequity');
			Route::post('simpanequity', [EquityController::class, 'simpan'])->name('simpanequity');
			Route::get('updateequity/{id}', [EquityController::class, 'edit'])->name('updateequity');
			Route::post('editequity/{id}', [EquityController::class, 'update'])->name('editequity');
			Route::post('deleteequity/{id}', [EquityController::class, 'hapus'])->name('deleteequity');

			// setting
			Route::get('setting/{id}', [SettingController::class, 'edit'])->name('setting');
			Route::post('editsetting/{id}', [SettingController::class, 'update'])->name('editsetting');

			// vm
			Route::get('vm/{id}', [VisiMisiController::class, 'edit'])->name('vm');
			Route::post('editvm/{id}', [VisiMisiController::class, 'update'])->name('editvm');

			// wcu
			Route::get('wcu/{id}', [WCUController::class, 'edit'])->name('wcu');
			Route::post('editwcu/{id}', [WCUController::class, 'update'])->name('editwcu');

			// profil
			Route::get('profil', [LoginController::class, 'profil'])->name('profil');

			// user
			Route::get('user', [LoginController::class, 'user'])->name('user');
			Route::get('adduser', [LoginController::class, 'input'])->name('adduser');
			Route::post('simpanuser', [LoginController::class, 'simpan'])->name('simpanuser');
			Route::get('updateuser/{id}', [LoginController::class, 'edit'])->name('updateuser');
			Route::post('edituser/{id}', [LoginController::class, 'update'])->name('edituser');
			Route::post('deleteuser/{id}', [LoginController::class, 'hapus'])->name('deleteuser');

			// visiting
			Route::get('visiting/{id}', [VisitingController::class, 'edit'])->name('visiting');
			Route::post('editvisiting/{id}', [VisitingController::class, 'update'])->name('editvisiting');

			// document
			Route::get('document', [VisitingController::class, 'document'])->name('document');
			Route::post('deletedocument/{id}', [VisitingController::class, 'hapus'])->name('deletedocument');

			// Enhanced Gold Profile
			Route::get('egp/{id}', [GoldProfileController::class, 'edit'])->name('egp');
			Route::post('editegp/{id}', [GoldProfileController::class, 'update'])->name('editegp');
			Route::post('deletegallery/{id?}', [GoldProfileController::class, 'hapus'])->name('deletegallery');

			// research_kategori
			Route::get('research_kategori', [ResearchController::class, 'kategori'])->name('admin_research_kategori');
			Route::get('addkategori', [ResearchController::class, 'add_kategori'])->name('addkategori');
			Route::post('simpankategori', [ResearchController::class, 'simpan_kategori'])->name('simpankategori');
			Route::get('updatekategori/{id}', [ResearchController::class, 'edit_kategori'])->name('updatekategori');
			Route::post('editkategori/{id}', [ResearchController::class, 'update_kategori'])->name('editkategori');
			Route::post('deletekategori/{id}', [ResearchController::class, 'hapus_kategori'])->name('deletekategori');

			// data_research
			Route::get('research', [ResearchController::class, 'research_data'])->name('admin_research');
			Route::get('addresearch', [ResearchController::class, 'add_research'])->name('addresearch');
			Route::post('simpanresearch', [ResearchController::class, 'simpan_research'])->name('simpanresearch');
			Route::get('updateresearch/{id}', [ResearchController::class, 'edit_research'])->name('updateresearch');
			Route::post('editresearch/{id}', [ResearchController::class, 'update_research'])->name('editresearch');
			Route::post('deleteresearch/{id}', [ResearchController::class, 'hapus_research'])->name('deleteresearch');
			Route::get('lihatresearch/{id}', [ResearchController::class, 'lihat_research'])->name('lihatresearch');


			// data fakultas
			Route::get('fakultas', [FakultasController::class, 'index'])->name('fakultas');
			Route::get('addfakultas', [FakultasController::class, 'add_fakultas'])->name('addfakultas');
			Route::post('simpanfakultas', [FakultasController::class, 'simpan_fakultas'])->name('simpanfakultas');
			Route::get('updatefakultas/{id}', [FakultasController::class, 'edit_fakultas'])->name('updatefakultas');
			Route::post('editfakultas/{id}', [FakultasController::class, 'update_fakultas'])->name('editfakultas');
			Route::post('deletefakultas/{id}', [FakultasController::class, 'hapus_fakultas'])->name('deletefakultas');

            // data jurusan
			Route::get('jurusan', [JurusanController::class, 'index'])->name('jurusan');
            Route::get('addjurusan', [JurusanController::class, 'add_jurusan'])->name('addjurusan');
			Route::post('simpanjurusan', [JurusanController::class, 'simpan_jurusan'])->name('simpanjurusan');
			Route::get('updatejurusan/{id}', [JurusanController::class, 'edit_jurusan'])->name('updatejurusan');
			Route::post('editjurusan/{id}', [JurusanController::class, 'update_jurusan'])->name('editjurusan');
			Route::post('deletejurusan/{id}', [JurusanController::class, 'hapus_jurusan'])->name('deletejurusan');

            // data dosen
			Route::get('dosen', [DosenController::class, 'index_admin_dosen'])->name('admin_dosen');
            // Route::get('adddosen', [DosenController::class, 'add_dosen'])->name('adddosen');
			Route::get('verifikasi_dosen', [DosenController::class, 'verifikasi_dosen'])->name('verifikasi_dosen');
            Route::post('verifikasi_dosen/{user}', [DosenController::class, 'verifyDosenUpdate'])->name('verifikasi_dosen_update');
			Route::get('lihat_dosen/{id}', [DosenController::class, 'lihat_dosen'])->name('admin_lihat_dosen');
			Route::post('deletedosen/{id}', [DosenController::class, 'hapus_dosen'])->name('deletedosen');


		});
	});


	// -------------------------------------------Dosen---------------------------------------------

	Route::prefix('dosen')->group(function () {

	Route::group(
		['middleware' => 'web', 'auth:dosenapp'],
		function () {
			Route::get('/', [DosenController::class, 'indexlogin'])->name('login_dosen');
			Route::post('dosenlogin.post', [DosenController::class, 'dosenlogin'])->name('dosenlogin.post');
			Route::get('register_dosen', [DosenController::class, 'register'])->name('register');
			Route::post('dosenregister', [DosenController::class, 'dosenregister'])->name('dosenregister');
			Route::get('home_dosen', [DosenController::class, 'homedosen'])->name('home_dosen');
			Route::get('profil_dosen', [DosenController::class, 'index_profil'])->name('profil_dosen');
			Route::post('editprofildosen/{id}', [DosenController::class, 'update_profil'])->name('editprofildosen');
            Route::get('/jurusan/{id}', [DosenController::class, 'getJurusan'])->name('getJurusan');
            Route::get('biografi', [DosenController::class, 'index_biografi'])->name('biografi');
			Route::post('editbiodosen/{id}', [DosenController::class, 'update_bio'])->name('editbiodosen');
            Route::get('gantipassword', [DosenController::class, 'ganti_pass'])->name('gantipassword');
			Route::post('editpassword/{id}', [DosenController::class, 'update_password'])->name('editpassword');
            Route::get('research', [DosenController::class, 'research'])->name('dosen_research');
            Route::get('dosen_add_research', [DosenController::class, 'add_research'])->name('dosen_add_research');
			Route::post('simpanresearch', [DosenController::class, 'simpan_research'])->name('dosen_simpan_research');
            Route::get('lihatresearch/{id}', [DosenController::class, 'lihat_research'])->name('dosen_lihat_research');
            Route::get('updateresearch/{id}', [DosenController::class, 'edit_research'])->name('dosen_update_research');
            Route::post('editresearch/{id}', [DosenController::class, 'update_research'])->name('dosen_edit_research');
            Route::post('dosen_delete_research/{id}', [DosenController::class, 'hapus_research'])->name('dosen_delete_research');
        }
	);
	});

	Route::post('logout_dosen', [DosenController::class, 'logout_dosen'])->name('logout_dosen');



	// -------------------------------------------landing page Route---------------------------------------------
	// home
	Route::get('/', [HomeController::class, 'indexhome'])->name('indexhome');
	Route::get('vm', [VisiMisiController::class, 'indexhome'])->name('visimisi');
	Route::get('world_class', [WCUController::class, 'indexhome'])->name('world_class');
	Route::get('frequently', [FaqController::class, 'indexhome'])->name('frequently');
	Route::get('download_file', [DownloadController::class, 'indexhome'])->name('download_file');
	Route::get('news', [NewsController::class, 'indexhome'])->name('news_lp');
	Route::get('evn', [EventController::class, 'indexhome'])->name('evn');
	Route::get('detailberita/{id}', [NewsController::class, 'detailberita'])->name('detailberita');
	Route::get('detailpages/{id}', [PagesController::class, 'detailpages'])->name('detailpages');
	Route::get('detailevent/{id}', [EventController::class, 'detailevent'])->name('detailevent');
	Route::get('visiting/{id}', [VisitingController::class, 'indexhome'])->name('visiting-home');
	Route::post('simpanvisiting', [VisitingController::class, 'simpan'])->name('simpanvisiting');
	Route::get('partner', [PartnersController::class, 'indexhome'])->name('partner');
	Route::get('add_news', [NewsController::class, 'add_news'])->name('add_news');
	Route::post('simpan_news', [NewsController::class, 'simpan_news'])->name('simpan_news');
	Route::get('gold_profile', [GoldProfileController::class, 'indexhome'])->name('gold_profile');
	Route::get('expert', [expertController::class, 'indexhome'])->name('expert');
	Route::get('expert-search', [expertController::class, 'search'])->name('searchDosen');
    Route::get('expert_faculty/{nama_fakultas}', [expertController::class, 'expert_faculty'])->name('expert_faculty');
    Route::get('expert_major/{nama_fakultas}', [expertController::class, 'expert_major'])->name('expert_major');

    Route::get('detailexpert/{nama}', [expertController::class, 'detailexpert'])->name('detailexpert');
	Route::get('research_kategori', [ResearchController::class, 'indexhome'])->name('research_kategori');
	Route::get('researches/{nama_kategori}', [ResearchController::class, 'research'])->name('researches');
	Route::get('research/{slug}', [ResearchController::class, 'research_detail'])->name('research_detail');



	// route custom
	Route::get('{nama_route}', [PagesController::class, 'namaroute']);

	//logout admin
	Route::post('logout', [LoginController::class, 'logout'])->name('logout');

	// Kerjasama Route

	Route::get('/kerjasama', [KerjasamaController::class, 'index'])->name('kerjasama');
});

