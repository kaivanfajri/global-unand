<?php

use App\Models\Banner;
use App\Models\Kerjasama;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\NavbarController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HomeUserContent;
use App\Http\Controllers\HomeuserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\VisimisiController;
use App\Http\Controllers\KerjasamaController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\SikernaController;
use App\Http\Controllers\StrukturorganisasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

//kategori
// Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
// Route::get('/kategoritambah', [KategoriController::class, 'tambah'])->name('kategoritambah');
// Route::post('/kategoriinsert', [KategoriController::class, 'insert'])->name('kategoriinsert');
// Route::get('/kategoriedit/{id}', [KategoriController::class, 'edit'])->name('kategoriedit');
// Route::post('/kategoriupdate/{id}', [KategoriController::class, 'update'])->name('kategoriupdate');
// Route::get('/kategoridelete/{id}', [KategoriController::class, 'hapus'])->name('kategoridelete');


//news
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/newsshow/{slug}', [NewsController::class, 'show'])->name('newsshow');
Route::get('/newstambah', [NewsController::class, 'tambah'])->name('newstambah');
Route::post('/newsinsert', [NewsController::class, 'insert'])->name('newsinsert');
Route::get('/newsedit/{id}', [NewsController::class, 'edit'])->name('newsedit');
Route::post('/newsupdate/{id}', [NewsController::class, 'update'])->name('newsupdate');
Route::get('/newsdelete/{id}', [NewsController::class, 'hapus'])->name('newsdelete');


//kerjasama
Route::get('/kerjasama', [KerjasamaController::class, 'index'])->name('kerjasama');
Route::get('/kerjasamashow/{id}', [KerjasamaController::class, 'show'])->name('kerjasamashow');
Route::get('/kerjasamatambah', [KerjasamaController::class, 'tambah'])->name('kerjasamatambah');
Route::post('/kerjasamainsert', [KerjasamaController::class, 'insert'])->name('kerjasamainsert');
Route::get('/kerjasamaedit/{id}', [KerjasamaController::class, 'edit'])->name('kerjasamaedit');
Route::post('/kerjasamaupdate/{id}', [KerjasamaController::class, 'update'])->name('kerjasamaupdate');
Route::get('/kerjasamadelete/{id}', [KerjasamaController::class, 'hapus'])->name('kerjasamadelete');

//banner
Route::get('/banner', [BannerController::class, 'index'])->name('banner');
Route::get('/bannershow/{id}', [BannerController::class, 'show'])->name('bannershow');
Route::get('/bannertambah', [BannerController::class, 'tambah'])->name('bannertambah');
Route::post('/bannerinsert', [BannerController::class, 'insert'])->name('bannerinsert');
Route::get('/banneredit/{id}', [BannerController::class, 'edit'])->name('banneredit');
Route::post('/bannerupdate/{id}', [BannerController::class, 'update'])->name('bannerupdate');
Route::get('/bannerdelete/{id}', [BannerController::class, 'hapus'])->name('bannerdelete');

//strukturorganisasi
Route::get('/strukturorganisasi', [StrukturorganisasiController::class, 'index'])->name('strukturorganisasi');
Route::get('/strukturorganisasishow/{id}', [StrukturorganisasiController::class, 'show'])->name('strukturorganisasishow');
Route::get('/strukturorganisasitambah', [StrukturorganisasiController::class, 'tambah'])->name('strukturorganisasitambah');
Route::post('/strukturorganisasiinsert', [StrukturorganisasiController::class, 'insert'])->name('strukturorganisasiinsert');
Route::get('/strukturorganisasiedit/{id}', [StrukturorganisasiController::class, 'edit'])->name('strukturorganisasiedit');
Route::post('/strukturorganisasiupdate/{id}', [StrukturorganisasiController::class, 'update'])->name('strukturorganisasiupdate');
Route::get('/strukturorganisasidelete/{id}', [StrukturorganisasiController::class, 'hapus'])->name('strukturorganisasidelete');

//about
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/aboutshow/{id}', [AboutController::class, 'show'])->name('aboutshow');
Route::get('/abouttambah', [AboutController::class, 'tambah'])->name('abouttambah');
Route::post('/aboutinsert', [AboutController::class, 'insert'])->name('aboutinsert');
Route::get('/aboutedit/{id}', [AboutController::class, 'edit'])->name('aboutedit');
Route::post('/aboutupdate/{id}', [AboutController::class, 'update'])->name('aboutupdate');
Route::get('/aboutdelete/{id}', [AboutController::class, 'hapus'])->name('aboutdelete');

//visimisi
Route::get('/visimisi', [VisimisiController::class, 'index'])->name('visimisi');
Route::get('/visimisishow/{id}', [VisimisiController::class, 'show'])->name('visimisishow');
Route::get('/visimisitambah', [VisimisiController::class, 'tambah'])->name('visimisitambah');
Route::post('/visimisiinsert', [VisimisiController::class, 'insert'])->name('visimisiinsert');
Route::get('/visimisiedit/{id}', [VisimisiController::class, 'edit'])->name('visimisiedit');
Route::post('/visimisiupdate/{id}', [VisimisiController::class, 'update'])->name('visimisiupdate');
Route::get('/visimisidelete/{id}', [VisimisiController::class, 'hapus'])->name('visimisidelete');

//layanan
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
Route::get('/layananshow/{id}', [LayananController::class, 'show'])->name('layananshow');
Route::get('/layanantambah', [LayananController::class, 'tambah'])->name('layanantambah');
Route::post('/layananinsert', [LayananController::class, 'insert'])->name('layananinsert');
Route::get('/layananedit/{id}', [LayananController::class, 'edit'])->name('layananedit');
Route::post('/layananupdate/{id}', [LayananController::class, 'update'])->name('layananupdate');
Route::get('/layanandelete/{id}', [LayananController::class, 'hapus'])->name('layanandelete');

//kegitan
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan');
Route::get('/kegiatanshow/{id}', [KegiatanController::class, 'show'])->name('kegiatanshow');
Route::get('/kegiatantambah', [KegiatanController::class, 'tambah'])->name('kegiatantambah');
Route::post('/kegiataninsert', [KegiatanController::class, 'insert'])->name('kegiataninsert');
Route::get('/kegiatanedit/{id}', [KegiatanController::class, 'edit'])->name('kegiatanedit');
Route::post('/kegiatanupdate/{id}', [KegiatanController::class, 'update'])->name('kegiatanupdate');
Route::get('/kegiatandelete/{id}', [KegiatanController::class, 'hapus'])->name('kegiatandelete');

//program
Route::get('/program', [ProgramController::class, 'index'])->name('program');
Route::get('/programshow/{id}', [ProgramController::class, 'show'])->name('programshow');
Route::get('/programtambah', [ProgramController::class, 'tambah'])->name('programtambah');
Route::post('/programinsert', [ProgramController::class, 'insert'])->name('programinsert');
Route::get('/programedit/{id}', [ProgramController::class, 'edit'])->name('programedit');
Route::post('/programupdate/{id}', [ProgramController::class, 'update'])->name('programupdate');
Route::get('/programdelete/{id}', [ProgramController::class, 'hapus'])->name('programdelete');


//setting
Route::get('/setting', [SettingController::class, 'index'])->name('setting');
Route::get('/settingshow/{id}', [SettingController::class, 'show'])->name('settingshow');
Route::get('/settingtambah', [SettingController::class, 'tambah'])->name('settingtambah');
Route::post('/settinginsert', [SettingController::class, 'insert'])->name('settinginsert');
Route::get('/settingedit/{id}', [SettingController::class, 'edit'])->name('settingedit');
Route::post('/settingupdate/{id}', [SettingController::class, 'update'])->name('settingupdate');
Route::get('/settingdelete/{id}', [SettingController::class, 'hapus'])->name('settingdelete');

//news
Route::get('/page', [PageController::class, 'index'])->name('page');
Route::get('/pageshow/{id}', [PageController::class, 'show'])->name('pageshow');
Route::get('/pagetambah', [PageController::class, 'tambah'])->name('pagetambah');
Route::post('/pageinsert', [PageController::class, 'insert'])->name('pageinsert');
Route::get('/pageedit/{id}', [PageController::class, 'edit'])->name('pageedit');
Route::post('/pageupdate/{id}', [PageController::class, 'update'])->name('pageupdate');
Route::get('/pagedelete/{id}', [PageController::class, 'hapus'])->name('pagedelete');

//download
Route::get('/download', [DownloadController::class, 'index'])->name('download');
Route::get('/downloadshow/{id}', [DownloadController::class, 'show'])->name('downloadshow');
Route::get('/downloadtambah', [DownloadController::class, 'tambah'])->name('downloadtambah');
Route::post('/downloadinsert', [DownloadController::class, 'insert'])->name('downloadinsert');
Route::get('/downloadedit/{id}', [DownloadController::class, 'edit'])->name('downloadedit');
Route::post('/downloadupdate/{id}', [DownloadController::class, 'update'])->name('downloadupdate');
Route::get('/downloaddelete/{id}', [DownloadController::class, 'hapus'])->name('downloaddelete');

//user
Route::get('/user', [UserController::class, 'index'])->name('user');
Route::get('/usershow/{id}', [UserController::class, 'show'])->name('usershow');
Route::get('/usertambah', [UserController::class, 'tambah'])->name('usertambah');
Route::post('/userinsert', [UserController::class, 'insert'])->name('userinsert');
Route::get('/useredit/{id}', [UserController::class, 'edit'])->name('useredit');
Route::post('/userupdate/{id}', [UserController::class, 'update'])->name('userupdate');
Route::get('/userdelete/{id}', [UserController::class, 'hapus'])->name('userdelete');

//nvbar
Route::get('/navbar', [NavbarController::class, 'index'])->name('navbar');
Route::get('/navbarshow/{id}', [NavbarController::class, 'show'])->name('navbarshow');
Route::get('/navbartambah', [NavbarController::class, 'tambah'])->name('navbartambah');
Route::post('/navbarinsert', [NavbarController::class, 'insert'])->name('navbarinsert');
Route::get('/navbaredit/{id}', [NavbarController::class, 'edit'])->name('navbaredit');
Route::post('/navbarupdate/{id}', [NavbarController::class, 'update'])->name('navbarupdate');
Route::get('/navbardelete/{id}', [NavbarController::class, 'hapus'])->name('navbardelete');

//panduan
Route::get('/panduan', [PanduanController::class, 'index'])->name('panduan');
Route::get('/panduanshow/{id}', [PanduanController::class, 'show'])->name('panduanshow');
Route::get('/panduantambah', [PanduanController::class, 'tambah'])->name('panduantambah');
Route::post('/panduaninsert', [PanduanController::class, 'insert'])->name('panduaninsert');
Route::get('/panduanedit/{id}', [PanduanController::class, 'edit'])->name('panduanedit');
Route::post('/panduanupdate/{id}', [PanduanController::class, 'update'])->name('panduanupdate');
Route::get('/panduandelete/{id}', [PanduanController::class, 'hapus'])->name('panduandelete');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// home user content
Route::get('/home_user_content', [HomeUserContent::class, 'index'])->name('home_content');
Route::get('/home_content_tambah', [HomeUserContent::class, 'tambah'])->name('home_content_tambah');
Route::post('/home_content_insert', [HomeUserContent::class, 'insert'])->name('home_content_insert');
Route::get('/home_content_edit/{id}', [HomeUserContent::class, 'edit'])->name('home_content_edit');
Route::post('/home_content_update/{id}', [HomeUserContent::class, 'update'])->name('home_content_update');
Route::get('delete_home_content/{id}', [HomeUserContent::class, 'hapus'])->name('delete_home_content');



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//user
Route::get('/', [HomeuserController::class, 'index'])->name('home')->middleware('visitor');
Route::get('/profil', [HomeuserController::class, 'profil'])->name('profil');
Route::get('/sidebar', [HomeuserController::class, 'sidebar'])->name('sidebar');
Route::get('/visimisis', [HomeuserController::class, 'visimisi'])->name('visimisis');
Route::get('/strukturorganisasis', [HomeuserController::class, 'strukturorganisasi'])->name('strukturorganisasis');
Route::get('/berita/{slug}', [HomeuserController::class, 'detailberita'])->name('detailberita');
Route::get('/layanans', [HomeuserController::class, 'layanan'])->name('layanans');
Route::get('/layanan/{id}', [HomeuserController::class, 'detaillayanan'])->name('detaillayanan');

Route::get('/kegiatans', [HomeuserController::class, 'kegiatan'])->name('kegiatans');
Route::get('/kegiatan/{id}', [HomeuserController::class, 'detailkegiatan'])->name('detailkegiatan');
Route::get('/downloads', [HomeuserController::class, 'download'])->name('downloads');


Route::get('/programs/{title}', [HomeuserController::class, 'programs'])->name('programs');
Route::get('/beritas/{nama_kategori}', [HomeuserController::class, 'berita'])->name('beritas');
Route::get('{nama_route}', [HomeuserController::class, 'namaroute']);
Route::get('detailpage/{id}', [HomeuserController::class, 'detailpage'])->name('detail');
