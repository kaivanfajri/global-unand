<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\HomeUserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeahlianController;
use App\Http\Controllers\MasaDepanController;
use App\Http\Controllers\ProdukImageController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeuserController as ControllersHomeuserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix("sub-inovasi")->group(function(){

//Halaman Admin
Route::get('/home', [HomeController::class, 'index'])->name('home_admin');

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
Route::get('/tambahkategori', [KategoriController::class, 'tambah'])->name('tambahkategori');
Route::get('/editkategori/{id}', [KategoriController::class, 'edit'])->name('editkategori');
Route::post('/insertkategori', [KategoriController::class, 'insert'])->name('insertkategori');
Route::post('/updatekategori/{id}', [KategoriController::class, 'update'])->name('updatekategori');
Route::get('/deletekategori/{id}', [KategoriController::class, 'delete'])->name('deletekategori');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
Route::get('/detailproduk/{slug}', [ProdukController::class, 'detail'])->name('detailproduk');
Route::get('/tambahproduk', [ProdukController::class, 'tambah'])->name('tambahproduk');
Route::get('/editproduk/{id}', [ProdukController::class, 'edit'])->name('editproduk');
Route::post('/insertproduk', [ProdukController::class, 'insert'])->name('insertproduk');
Route::post('/updateproduk/{id}', [ProdukController::class, 'update'])->name('updateproduk');
Route::get('/deleteproduk/{id}', [ProdukController::class, 'delete'])->name('deleteproduk');

Route::get('/produkimage', [ProdukImageController::class, 'index'])->name('produkimage');
Route::get('/tambahprodukimage', [ProdukImageController::class, 'tambah'])->name('tambahprodukimage');
Route::get('/editprodukimage/{id}', [ProdukImageController::class, 'edit'])->name('editprodukimage');
Route::post('/insertprodukimage', [ProdukImageController::class, 'insert'])->name('insertprodukimage');
Route::post('/updateprodukimage/{id}', [ProdukImageController::class, 'update'])->name('updateprodukimage');
Route::get('/deleteprodukimage/{id}', [ProdukImageController::class, 'delete'])->name('deleteprodukimage');

Route::get('/client', [ClientController::class, 'index'])->name('client');
Route::get('/tambahclient', [ClientController::class, 'tambah'])->name('tambahclient');
Route::get('/editclient/{id}', [ClientController::class, 'edit'])->name('editclient');
Route::post('/insertclient', [ClientController::class, 'insert'])->name('insertclient');
Route::post('/updateclient/{id}', [ClientController::class, 'update'])->name('updateclient');
Route::get('/deleteclient/{id}', [ClientController::class, 'delete'])->name('deleteclient');
Route::post('/updatecontent/{id}', [ClientController::class, 'update_content'])->name('updatecontent');


Route::get('/setting', [SettingController::class, 'index'])->name('setting');
Route::get('/tambahsetting', [SettingController::class, 'tambah'])->name('tambahsetting');
Route::get('/editsetting/{id}', [SettingController::class, 'edit'])->name('editsetting');
Route::post('/insertsetting', [SettingController::class, 'insert'])->name('insertsetting');
Route::post('/updatesetting/{id}', [SettingController::class, 'update'])->name('updatesetting');
Route::get('/deletesetting/{id}', [SettingController::class, 'delete'])->name('deletesetting');


// Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
// Route::get('/detailberita/{slug}', [BeritaController::class, 'detail'])->name('detailberita');
// Route::get('/tambahberita', [BeritaController::class, 'tambah'])->name('tambahberita');
// Route::get('/editberita/{id}', [BeritaController::class, 'edit'])->name('editberita');
// Route::post('/insertberita', [BeritaController::class, 'insert'])->name('insertberita');
// Route::post('/updateberita/{id}', [BeritaController::class, 'update'])->name('updateberita');
// Route::get('/deleteberita/{id}', [BeritaController::class, 'delete'])->name('deleteberita');


Route::get('/banner', [BannerController::class, 'index'])->name('banner');
Route::get('/detailbanner/{id}', [BannerController::class, 'detail'])->name('detailbanner');
Route::get('/tambahbanner', [BannerController::class, 'tambah'])->name('tambahbanner');
Route::get('/editbanner/{id}', [BannerController::class, 'edit'])->name('editbanner');
Route::post('/insertbanner', [BannerController::class, 'insert'])->name('insertbanner');
Route::post('/updatebanner/{id}', [BannerController::class, 'update'])->name('updatebanner');
Route::get('/deletebanner/{id}', [BannerController::class, 'delete'])->name('deletebanner');

Route::get('/user', [UserController::class, 'index'])->name('user');
Route::get('/detailuser/{id}', [UserController::class, 'detail'])->name('detailuser');
Route::get('/tambahuser', [UserController::class, 'tambah'])->name('tambahuser');
Route::get('/edituser/{id}', [UserController::class, 'edit'])->name('edituser');
Route::post('/insertuser', [UserController::class, 'insert'])->name('insertuser');
Route::post('/updateuser/{id}', [UserController::class, 'update'])->name('updateuser');
Route::get('/deleteuser/{id}', [UserController::class, 'delete'])->name('deleteuser');

Route::get('/event', [EventController::class, 'index'])->name('event');
Route::get('/detailevent/{slug}', [EventController::class, 'detail'])->name('detailevent');
Route::get('/tambahevent', [EventController::class, 'tambah'])->name('tambahevent');
Route::get('/editevent/{id}', [EventController::class, 'edit'])->name('editevent');
Route::post('/insertevent', [EventController::class, 'insert'])->name('insertevent');
Route::post('/updateevent/{id}', [EventController::class, 'update'])->name('updateevent');
Route::get('/deleteevent/{id}', [EventController::class, 'delete'])->name('deleteevent');

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/detailabout/{id}', [AboutController::class, 'detail'])->name('detailabout');
Route::get('/tambahabout', [AboutController::class, 'tambah'])->name('tambahabout');
Route::get('/editabout/{id}', [AboutController::class, 'edit'])->name('editabout');
Route::post('/insertabout', [AboutController::class, 'insert'])->name('insertabout');
Route::post('/updateabout/{id}', [AboutController::class, 'update'])->name('updateabout');
Route::get('/deleteabout/{id}', [AboutController::class, 'delete'])->name('deleteabout');

Route::get('/page', [PageController::class, 'index'])->name('page');
Route::get('/detailpage/{id}', [PageController::class, 'detail'])->name('detailpage');
Route::get('/tambahpage', [PageController::class, 'tambah'])->name('tambahpage');
Route::get('/editpage/{id}', [PageController::class, 'edit'])->name('editpage');
Route::post('/insertpage', [PageController::class, 'insert'])->name('insertpage');
Route::post('/updatepage/{id}', [PageController::class, 'update'])->name('updatepage');
Route::get('/deletepage/{id}', [PageController::class, 'delete'])->name('deletepage');

Route::get('/keahlian', [KeahlianController::class, 'index'])->name('keahlian');
Route::get('/tambahkeahlian', [KeahlianController::class, 'tambah'])->name('tambahkeahlian');
Route::get('/editkeahlian/{id}', [KeahlianController::class, 'edit'])->name('editkeahlian');
Route::post('/insertkeahlian', [KeahlianController::class, 'insert'])->name('insertkeahlian');
Route::post('/updatekeahlian/{id}', [KeahlianController::class, 'update'])->name('updatekeahlian');
Route::get('/deletekeahlian/{id}', [KeahlianController::class, 'delete'])->name('deletekeahlian');

Route::get('/masadepan', [MasaDepanController::class, 'index'])->name('masadepan');
Route::get('/tambahmasadepan', [MasaDepanController::class, 'tambah'])->name('tambahmasadepan');
Route::get('/editmasadepan/{id}', [MasaDepanController::class, 'edit'])->name('editmasadepan');
Route::post('/insertmasadepan', [MasaDepanController::class, 'insert'])->name('insertmasadepan');
Route::post('/updatemasadepan/{id}', [MasaDepanController::class, 'update'])->name('updatemasadepan');
Route::get('/deletemasadepan/{id}', [MasaDepanController::class, 'delete'])->name('deletemasadepan');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/tambahmenu', [MenuController::class, 'tambah'])->name('tambahmenu');
Route::get('/editmenu/{id}', [MenuController::class, 'edit'])->name('editmenu');
Route::post('/insertmenu', [MenuController::class, 'insert'])->name('insertmenu');
Route::post('/updatemenu/{id}', [MenuController::class, 'update'])->name('updatemenu');
Route::get('/deletemenu/{id}', [MenuController::class, 'delete'])->name('deletemenu');

Route::get('/panduan', [PanduanController::class, 'index'])->name('panduan');
Route::get('/tambahpanduan', [PanduanController::class, 'tambah'])->name('tambahpanduan');
Route::get('/editpanduan/{id}', [PanduanController::class, 'edit'])->name('editpanduan');
Route::post('/insertpanduan', [PanduanController::class, 'insert'])->name('insertpanduan');
Route::post('/updatepanduan/{id}', [PanduanController::class, 'update'])->name('updatepanduan');
Route::get('/deletepanduan/{id}', [PanduanController::class, 'delete'])->name('deletepanduan');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Halaman User
Route::get('/', [HomeUserController::class, 'index'])->middleware('visit')->name('home_user');
Route::get('/tentangkami', [HomeUserController::class, 'tentang'])->name('tentangkami');

Route::get('/produks', [HomeUserController::class, 'produk'])->name('produks');
Route::get('/detailproduks/{slug}', [HomeUserController::class, 'detailproduk'])->name('detailproduks');
Route::get('/detailkategoris/{nama_kategori}', [HomeUserController::class, 'detailkategori'])->name('detailkategoris');
Route::get('product-search', [HomeuserController::class, 'search'])->name('searchProduk');


Route::get('/beritas', [HomeUserController::class, 'berita'])->name('beritas');
Route::get('/detailberitas/{slug}', [HomeUserController::class, 'detailberita'])->name('detailberitas');

Route::get('/events', [HomeUserController::class, 'event'])->name('events');
Route::get('/detailevents/{slug}', [HomeUserController::class, 'detailevent'])->name('detailevents');

Route::get('{nama_route}', [HomeUserController::class, 'namaroute']);
Route::get('detailpages/{id}', [HomeUserController::class, 'detailpage'])->name('detailpages');

});
