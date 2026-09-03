<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    AppAdminController,
    AppController,
    AuthController,
    LandController
};
use App\Http\Controllers\Admin\{
    AdminController,
    AdminPermissionController,
    BeritaController,
    BirthdayCardController,
    ConfigController,
    EmailBlastingController,
    EventController,
    FakultasController,
    ProgramStudiController,
    MahasiswaController,
    MerchandiseController,
    StrukturController,
    StorySuccessController,
    DownloadController,
    LokerController,
    ProfileController,
    StatistikController,
    ImpersonateController
};

use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\AskMahasiswaToFillOutIdentity;
use App\Http\Middleware\RedirectIfAuthenticated;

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

Route::prefix("sub-alumni")->group(function () {

    Route::controller(LandController::class)->group(function () {
        Route::get('/', 'home')->name('land.home');
        Route::get('/event', 'event')->name('land.event');
        Route::get('/event/{slug}', 'event_read')->name('land.event.read');
        Route::get('/news', 'news')->name('land.news');
        Route::get('/news/{slug}', 'news_read')->name('land.news.read');
        Route::get('/story', 'story')->name('land.story');
        Route::get('/story/{slug}', 'story_read')->name('land.story.read');
        Route::get('/wakaf', 'wakaf')->name('land.wakaf');
        Route::get('/merchandise', 'merchandise')->name('land.merchandise');
        Route::get('/merchandise/{slug}', 'merchandise_read')->name('land.merchandise.read');
        Route::get('/career', 'career')->name('land.career');
        Route::get('/career/{id}', 'career_read')->name('land.career.read');
        Route::get('/struktur', 'struktur')->name('land.struktur');
        Route::get('/profile', 'profile')->name('land.profile');
    });

    Route::prefix('web-app')->name('app.')->group(function () {

        Route::get('/emailblasting/queue', [EmailBlastingController::class, 'queue'])->name('app.emailblasting.queue');
        Route::get('/birthday/queue', [BirthdayCardController::class, 'send_queue'])->name('app.birthday.queue');

        //! Unauthentication
        Route::controller(AuthController::class)->middleware([RedirectIfAuthenticated::class])->group(function () {

            Route::get('/login', 'login')->name('login');
            Route::post('/login', 'login_action')->name('login.action');
            Route::get('/register', 'register')->name('register');
            Route::post('/register', 'register_action')->name('register.action');

            Route::middleware(['auth'])->withoutMiddleware([RedirectIfAuthenticated::class])->group(function () {
                Route::get('/verify', 'verify')->name('verify');
                Route::post('/verify', 'verify_action')->name('verify.action');
            });
        });
        Route::controller(AuthController::class)->group(function () {
            Route::get('/logout', 'logout_action')->name('logout.action');
        });

        //* Authenticated
        Route::middleware(['auth', AskMahasiswaToFillOutIdentity::class])->group(function () {

            Route::controller(AppController::class)->group(function () {
                Route::get('/', 'home')->name('home');
                Route::get('/account/{id?}', 'account')->name('account');
                Route::patch('/mahasiswa/updateBy/{id}', 'updateMahasiswa')->name('mahasiswa.update');
                Route::patch('/user/updateBy/{id}', 'updateUser')->name('user.update');
                Route::get('/settings', 'settings')->name('settings'); //TODO
                Route::get('/event', 'event')->name('event'); //TODO
                Route::get('/download', 'download')->name('download');
                Route::get('/download/{filename}', 'download_action')->name('download.action');

                Route::get('/loker', 'loker')->name('loker');
                Route::get('/loker/{id}', 'loker_detail')->name('loker.view');

                // Wakaf
                Route::get('/admin/wakaf', 'wakaf')->name('wakaf'); //TODO
                Route::get('/admin/wakaf/tambah', 'create')->name('tambahwakaf'); //TODO
                Route::post('/admin/wakaf/tambah', 'store')->name('wakaf.simpan'); //TODO
                Route::get('/admin/wakaf/edit/{id}', 'edit')->name('wakaf.edit');
                Route::patch('/admin/wakaf/edit/{id}', 'update')->name('wakaf.update');
                Route::post('/admin/wakaf/hapus/{id}', 'destroy')->name('wakaf.destroy');

                // Chat
                Route::get('/chat', 'chat_list')->name('chat');

                // Chat Private
                Route::get('/chat/{user_id}', 'chat_private')->name('chat.private');
                Route::post('/chat/{user_id}/send', 'chat_private_send')->name('chat.private.send');
                Route::get('/chat/{user_id}/fetch', 'chat_private_fecth')->name('chat.private.fetch');

                // Chat Group
                //TODO

            });

            // Impersonate stop - OUTSIDE AdminOnly so non-admin users can stop impersonation
            Route::post('/admin/impersonate/stop', [ImpersonateController::class, 'stop'])->name('admin.impersonate.stop');

            Route::prefix('admin')->name('admin.')->middleware([AdminOnly::class])->group(function () {

                Route::prefix('impersonate')->name('impersonate.')->middleware(['superadmin', 'throttle:5,1'])->group(function () {
                    Route::get('/', [ImpersonateController::class, 'index'])->name('index');
                    Route::post('/start', [ImpersonateController::class, 'start'])->name('start');
                    Route::get('/logs', [ImpersonateController::class, 'logs'])->name('logs');
                });

                Route::controller(AppAdminController::class)->group(function () {

                    Route::get('/berita', 'berita')->name('berita'); //TODO

                    Route::get('/dashboard', function () {
                        return view('pages.dashboard');
                    })->name('dashboard'); //TODO

                    Route::post('/user/{id}', 'user_update')->name('user.update');
                });

                // Statistik
                Route::get('statistik/allcity', [StatistikController::class, 'allcity'])->name('statistik.allcity');
                Route::get('statistik/allcountry', [StatistikController::class, 'allcountry'])->name('statistik.allcountry');
                Route::post('statistik/analyze', [StatistikController::class, 'analyze'])->name('statistik.analyze');
                Route::resource('statistik', StatistikController::class);

                // Admin
                Route::resource('admin', AdminController::class);

                // Mahasiswa
                Route::resource('mahasiswa', MahasiswaController::class);
                Route::get('mahasiswa/filtered/{filter?}', [MahasiswaController::class, 'filtered'])->name('mahasiswa.filtered');
                Route::post('import/mahasiswa', [MahasiswaController::class, 'import'])->name('mahasiswa.import');
                Route::get('export/mahasiswa', [MahasiswaController::class, 'export'])->name('mahasiswa.export');
                Route::get('download/mahasiswa', [MahasiswaController::class, 'download'])->name('mahasiswa.download');

                // Berita
                // Route::resource('berita', BeritaController::class);

                // Event
                Route::resource('event', EventController::class);

                // Merchandise
                Route::resource('merchandise', MerchandiseController::class);

                // Struktur
                Route::resource('struktur', StrukturController::class);

                // Storysuccess
                Route::resource('storysuccess', StorySuccessController::class);

                // Download
                Route::resource('download', DownloadController::class);

                // Loker
                Route::resource('loker', LokerController::class);

                // Fakultas
                Route::controller(FakultasController::class)->name('fakultas.')->group(function () {
                    Route::get('/fakultas', 'fakultas')->name('index');
                    Route::get('/fakultas/create', 'fakultas_create')->name('create');
                    Route::post('/fakultas/store', 'fakultas_store')->name('store');
                    Route::get('/fakultas/{id}', 'fakultas_detail')->name('detail');
                    Route::post('/fakultas/{id}', 'fakultas_update')->name('update');
                    Route::get('/fakultas/{id}/delete', 'fakultas_destroy')->name('destroy');
                });

                // Program Studi
                Route::controller(ProgramStudiController::class)->name('programstudi.')->group(function () {
                    Route::get('/programstudi', 'programstudi')->name('index');
                    Route::get('/programstudi/create', 'programstudi_create')->name('create');
                    Route::post('/programstudi/store', 'programstudi_store')->name('store');
                    Route::get('/programstudi/{id}', 'programstudi_detail')->name('detail');
                    Route::post('/programstudi/{id}', 'programstudi_update')->name('update');
                    Route::get('/programstudi/{id}/delete', 'programstudi_destroy')->name('destroy');
                });

                Route::controller(EmailBlastingController::class)->name('emailblasting.')->group(function () {
                    Route::get('/emailblasting', 'index')->name('index');
                    Route::get('/emailblasting/queue', 'queue')->name('queue');
                    Route::post('/emailblasting/send', 'send')->name('send');
                    Route::post('/emailblasting/image/upload', 'image_upload')->name('image_upload');
                    Route::get('/emailblasting/delete/{id?}', 'delete')->name('delete');
                    Route::post('/emailblasting/mailchimp/sync', 'syncMailchimp')->name('mailchimp.sync');
                    Route::post('/emailblasting/mailchimp/send', 'sendViaMailchimp')->name('mailchimp.send');
                    Route::post('/emailblasting/mailchimp/test', 'testMailchimp')->name('mailchimp.test');
                });

                Route::controller(BirthdayCardController::class)->name('birthday.')->group(function () {
                    Route::get('/birthday', 'index')->name('index');
                    Route::post('/birthday/send', 'send')->name('send');
                    Route::post('/birthday/image/upload', 'image_upload')->name('image_upload');
                    Route::get('/birthday/delete/{id?}', 'delete')->name('delete');

                    // Mailchimp integration routes
                    Route::post('/birthday/mailchimp/toggle', 'toggleMailchimp')->name('mailchimp.toggle');
                    Route::post('/birthday/mailchimp/sync', 'manualSyncMailchimp')->name('mailchimp.sync');
                    Route::post('/birthday/mailchimp/send', 'manualSendMailchimp')->name('mailchimp.send');
                    Route::get('/birthday/mailchimp/stats', 'getMailchimpStats')->name('mailchimp.stats');
                });

                Route::controller(ConfigController::class)->name('config.')->group(function () {
                    Route::get('/config', 'edit')->name('edit');
                    Route::patch('/config', 'update')->name('update');
                });

                Route::controller(AdminPermissionController::class)->name('admin_permission.')->group(function () {
                    Route::get('/admin-permission', 'edit')->name('edit');
                    Route::patch('/admin-permission', 'update')->name('update');
                });

                Route::controller(ProfileController::class)->name('profile.')->group(function () {
                    Route::get('/profile', 'edit')->name('edit');
                    Route::patch('/profile', 'update')->name('update');
                });
            });
        });
    });

    Route::get('/mahasiswa/ajax', [AppController::class, 'ajax_mahasiswa'])->name('ajax_mahasiswa');
});
