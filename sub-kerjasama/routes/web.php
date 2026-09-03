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
	StudyController,
	InternasionalController,
	PartnersController,
	GlobalController,
	VisitingController,
	EventController,
	EquityController,
	PimpinanController,
	GoldProfileController,
	KerjasamaController,
	LogoMitraController,
	MekanismeController,
	MitraController,
	PengajuanController,
	ProfileController,
	StrukturController,
	TentangKamiController,
};

Route::prefix("sub-kerjasama")->group(function () {

	Route::prefix('admin')->group(function () {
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

			// study
			Route::get('study', [StudyController::class, 'index'])->name('study');
			Route::get('addstudy', [StudyController::class, 'input'])->name('addstudy');
			Route::post('simpanstudy', [StudyController::class, 'simpan'])->name('simpanstudy');
			Route::get('updatestudy/{id}', [StudyController::class, 'edit'])->name('updatestudy');
			Route::post('editstudy/{id}', [StudyController::class, 'update'])->name('editstudy');
			Route::post('deletestudy/{id}', [StudyController::class, 'hapus'])->name('deletestudy');

			// mitra
			Route::get('mitra', [MitraController::class, 'index'])->name('mitra');
			Route::get('addmitra', [MitraController::class, 'input'])->name('addmitra');
			Route::get('sync_mitra', [MitraController::class, 'sync_mitra'])->name('sync_mitra');
			Route::get('analytics_mitra', [MitraController::class, 'analytics_mitra'])->name('analytics_mitra');
			Route::post('simpanmitra', [MitraController::class, 'simpan'])->name('simpanmitra');
			Route::get('updatemitra/{id}', [MitraController::class, 'edit'])->name('updatemitra');
			Route::post('editmitra/{id}', [MitraController::class, 'update'])->name('editmitra');
			Route::post('deletemitra/{id}', [MitraController::class, 'hapus'])->name('deletemitra');

			// pimpinan
			Route::get('pimpinan', [PimpinanController::class, 'index'])->name('pimpinan');
			Route::get('addpimpinan', [PimpinanController::class, 'input'])->name('addpimpinan');
			Route::post('simpanpimpinan', [PimpinanController::class, 'simpan'])->name('simpanpimpinan');
			Route::get('updatepimpinan/{id}', [PimpinanController::class, 'edit'])->name('updatepimpinan');
			Route::post('editpimpinan/{id}', [PimpinanController::class, 'update'])->name('editpimpinan');
			Route::post('deletepimpinan/{id}', [PimpinanController::class, 'hapus'])->name('deletepimpinan');

			// download
			Route::get('download', [DownloadController::class, 'index'])->name('download');
			Route::get('adddownload', [DownloadController::class, 'input'])->name('adddownload');
			Route::post('simpandownload', [DownloadController::class, 'simpan'])->name('simpandownload');
			Route::get('updatedownload/{id}', [DownloadController::class, 'edit'])->name('updatedownload');
			Route::post('editdownload/{id}', [DownloadController::class, 'update'])->name('editdownload');
			Route::post('deletedownload/{id}', [DownloadController::class, 'hapus'])->name('deletedownload');

			// news
			// Route::get('news', [NewsController::class, 'index'])->name('news');
			// Route::get('addnews', [NewsController::class, 'input'])->name('addnews');
			// Route::post('simpannews', [NewsController::class, 'simpan'])->name('simpannews');
			// Route::get('updatenews/{id}', [NewsController::class, 'edit'])->name('updatenews');
			// Route::post('editnews/{id}', [NewsController::class, 'update'])->name('editnews');
			// Route::post('deletenews/{id}', [NewsController::class, 'hapus'])->name('deletenews');

			// pages
			Route::get('pages', [PagesController::class, 'index'])->name('pages');
			Route::get('addpages', [PagesController::class, 'input'])->name('addpages');
			Route::post('simpanpages', [PagesController::class, 'simpan'])->name('simpanpages');
			Route::get('updatepages/{id}', [PagesController::class, 'edit'])->name('updatepages');
			Route::post('editpages/{id}', [PagesController::class, 'update'])->name('editpages');
			Route::post('deletepages/{id}', [PagesController::class, 'hapus'])->name('deletepages');

			// setting
			Route::get('setting/{id}', [SettingController::class, 'edit'])->name('setting');
			Route::post('editsetting/{id}', [SettingController::class, 'update'])->name('editsetting');

			// Pengajuan
			Route::get('pengajuan', [PengajuanController::class, 'pengajuan'])->name('pengajuan');
			Route::get('editpengajuan/{id}', [PengajuanController::class, 'editpengajuan'])->name('editpengajuan');
			Route::post('updatepengajuan/{id}', [PengajuanController::class, 'updatepengajuan'])->name('updatepengajuan');
			Route::post('deletepengajuan/{id}', [PengajuanController::class, 'deletepengajuan'])->name('deletepengajuan');
			Route::get('downloadpengajuan/{id}', [PengajuanController::class, 'downloadpengajuan'])->name('downloadpengajuan');

			// vm
			Route::get('vm/{id}', [VisiMisiController::class, 'edit'])->name('vm');
			Route::post('editvm/{id}', [VisiMisiController::class, 'update'])->name('editvm');

			// struktur
			Route::get('struktur/{id}', [StrukturController::class, 'edit'])->name('structure');
			Route::post('editstruktur/{id}', [StrukturController::class, 'update'])->name('editstructure');

			// mekanisme
			Route::get('mekanisme/{id}', [MekanismeController::class, 'edit'])->name('mechanism');
			Route::post('editmekanisme/{id}', [MekanismeController::class, 'update'])->name('editmechanism');

			// tentangkami
			Route::get('tentangkami/{id}', [TentangKamiController::class, 'edit'])->name('tentangkami');
			Route::post('edittentangkami/{id}', [TentangKamiController::class, 'update'])->name('edittentangkami');

			// kerjasama
			Route::get('kerjasama/{id}', [KerjasamaController::class, 'editkerjasama'])->name('cooperation');
			Route::post('editkerjasama/{id}', [KerjasamaController::class, 'updatekerjasama'])->name('editcooperation');

			// profil
			Route::get('profil', [LoginController::class, 'profil'])->name('profil');
			Route::post('editprofil/{id}', [LoginController::class, 'editprofil'])->name('editprofil');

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
		});
	});


	// -------------------------------------------landing page Route---------------------------------------------
	// home
	Route::get('/', [HomeController::class, 'indexhome'])->name('indexhome');
	Route::get('news', [NewsController::class, 'indexhome'])->name('news_lp');
	Route::get('detailberita/{id}', [NewsController::class, 'detailberita'])->name('detailberita');
	Route::get('detailpages/{id}', [PagesController::class, 'detailpages'])->name('detailpages');

	Route::get('/update', [LogoMitraController::class, 'indexLogo'])->name('indexLogo');
	Route::post('/update-image', [LogoMitraController::class, 'updateLogo'])->name('updateLogo');

	// profil
	Route::get('/visimisi', [ProfileController::class, 'visimisi'])->name('visimisi');
	Route::get('/struktur', [ProfileController::class, 'struktur'])->name('struktur');
	Route::get('/pimpinan', [ProfileController::class, 'pimpinan'])->name('leadership');
	Route::get('/aboutus', [ProfileController::class, 'aboutus'])->name('aboutus');

	// Pengajuan Route
	Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuandata');
	Route::post('/tambahpengajuan', [PengajuanController::class, 'tambahpengajuan'])->name('tambahpengajuan');

	// kerjasama
	Route::get('/kerjasama', [KerjasamaController::class, 'kerjasama'])->name('kerjasama');
	Route::get('/template', [KerjasamaController::class, 'template'])->name('template');
	Route::get('/daftar_mitra', [KerjasamaController::class, 'mitra'])->name('daftar_mitra');
	Route::get('/mekanisme', [KerjasamaController::class, 'mekanisme'])->name('mekanisme');
    Route::get('/search-mitra', [KerjasamaController::class, 'searchMitra'])->name('searchMitra');


	// route custom
	Route::get('{nama_route}', [PagesController::class, 'namaroute']);

	//logout
	Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});
