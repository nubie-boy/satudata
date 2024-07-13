<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    LoginController,
    AdminController,
    UserController,
    SkpdController,
    DprdController,
    JenisDataController,
    AttributeController,
    AttributeDetailController,
    DataStatistikController,
    JenisDataUserController,
    AttributeUserController,
    AttributeDetailUserController,
    BidangUrusanController,
    DataKesehatanController,
    DataStatistikUserController,
    EwalidataController,
    LandingController,
    DefinisiOperasionalController,
    InfoGrafisController,
    KritikSaranController,
    LaporanController,
    LogDownloadFileController,
    PublikasiController,
    RumahSewaController
};
use App\Http\Middleware\HasValidCaptcha;
use App\Models\InfoGrafis;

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


// Route::get('/index', function () {
//     return view('index');
// });


Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/pagination', [LandingController::class, 'fetch_data']);
Route::get('/login-index', [LoginController::class, 'index'])->name('login');
Route::post('/login/ceklogin', [LoginController::class, 'ceklogin'])->name('ceklogin');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/data-statistik/{id}', [LandingController::class, 'data_statistik'])->name('landing.data.statistik');
Route::get('/data-skpd/{id}', [LandingController::class, 'skpd'])->name('landing.data.skpd');
Route::get('/tabel-data-statistik', [LandingController::class, 'tabel_data_statistik'])->name('landing.tabel_data_statistik');
Route::get('/tabel-data-skpd', [LandingController::class, 'tabel_data_skpd'])->name('landing.tabel_data_skpd');

Route::post('/pdf/{uuid}', [LaporanController::class, 'pdf'])->name('pdf')->middleware(HasValidCaptcha::class);
Route::post('/excel', [LaporanController::class, 'excel'])->name('excel');

Route::get('/demografi', [LandingController::class, 'demografi'])->name('demografi');
Route::get('/pariwisata', [LandingController::class, 'pariwisata'])->name('pariwisata');
Route::get('/pendidikan', [LandingController::class, 'pendidikan'])->name('pendidikan');

// EWALIDATA LANDING
Route::get('/e-walidata', [LandingController::class, 'ewalidata'])->name('EwalidataIndex');
Route::get('/e-walidata/filter', [LandingController::class, 'filterEwalidata'])->name('EwalidataFilter');

// API SIP-KAWAN (DATA RUMAH SEWA)
Route::get('/apiRumahSewa', [LandingController::class, 'apiRumahSewa'])->name('apiRumahSewaIndex');

// PUBLIKASI
Route::get('/publikasi', [LandingController::class, 'publikasi'])->name('publikasiIndex');
Route::post('/publikasi/view', [LandingController::class, 'publikasi_view'])->name('publikasiView');
Route::post('/publikasi-download', [LandingController::class, 'download_publikasi'])->name('publikasiDownload');

// INFOGRAFIS
Route::get('/infografis', [LandingController::class, 'infografis'])->name('infografisIndex');
Route::post('/infografis/view', [LandingController::class, 'infografis_view'])->name('infografisView');
Route::post('/infografis/download', [LandingController::class, 'infografis_download'])->name('infografisDownload');

// KRITIK SARAN
Route::post('/kritik-saran/simpan', [LandingController::class, 'kritik_saran'])->name('kritikSaranSimpan');

// DATA KESEHATAN
Route::get('/data-kesehatan', [LandingController::class, 'data_kesehatan'])->name('dataKesehatanIndex');
Route::get('/data-kesehatan/detail/{id}', [LandingController::class, 'data_kesehatan_detail'])->name('dataKesehatanDetail');
Route::post('/data-kesehatan/view', [LandingController::class, 'data_kesehatan_view'])->name('dataKesehatanView');


// API DOWNLOAD DATA EXCEL SATU DATA BANUA (PROVINSI)
Route::get('/unduh/{jenis_data_id}', [LandingController::class, 'apiUnduhExcel'])->name('landing.apiUnduhExcelIndex');


Route::middleware(['admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('adminIndex');

        // KRITIK SARAN
        Route::get('kritik-saran/', [KritikSaranController::class, 'index'])->name('kritikSaranIndex');
        Route::delete('kritik-saran/hapus/{id}', [KritikSaranController::class, 'Hapus'])->name('kritikSaranHapus');

        // INTEGRASI DATA KESEHATAN KE DINAS KESEHATAN
        Route::get('kesehatan/', [DataKesehatanController::class, 'index'])->name('dataKesehatanIndex');
        Route::get('kesehatan/detail/{id}', [DataKesehatanController::class, 'detail'])->name('dataKesehatanDetail');
        Route::post('kesehatan/simpan', [DataKesehatanController::class, 'import'])->name('dataKesehatanSimpan');
        Route::delete('kesehatan/hapus/{id}', [DataKesehatanController::class, 'hapus'])->name('dataKesehatanHapus');

        // INFO GRAFIS
        Route::get('infografis/', [InfoGrafisController::class, 'index'])->name('infografisIndex');
        Route::get('infografis/tambah', [InfoGrafisController::class, 'tambah'])->name('infografisTambah');
        Route::post('infografis/simpan', [InfoGrafisController::class, 'simpan'])->name('infografisSimpan');
        Route::get('infografis/edit/{id}', [InfoGrafisController::class, 'edit'])->name('infografisEdit');
        Route::put('infografis/update/{id}', [InfoGrafisController::class, 'update'])->name('infografisUpdate');
        Route::delete('infografis/hapus/{id}', [InfoGrafisController::class, 'hapus'])->name('infografisHapus');

        // PUBLIKASI
        Route::get('publikasi/', [PublikasiController::class, 'index'])->name('publikasiIndex');
        Route::get('publikasi/tambah', [PublikasiController::class, 'tambah'])->name('publikasiTambah');
        Route::post('publikasi/simpan', [PublikasiController::class, 'simpan'])->name('publikasiSimpan');
        Route::get('publikasi/edit/{id}', [PublikasiController::class, 'edit'])->name('publikasiEdit');
        Route::put('publikasi/update/{id}', [PublikasiController::class, 'update'])->name('publikasiUpdate');
        Route::delete('publikasi/hapus/{id}', [PublikasiController::class, 'hapus'])->name('publikasiHapus');

        // BIDANG URUSAN TARIKAN SIPD
        Route::get('/bidangurusansipd', [EwalidataController::class, 'getBidangUrusan'])->name('getBidangUrusanSipd');

        // LOG FILE DOWNLOAD
        Route::get('/log-file-download', [LogDownloadFileController::class, 'index'])->name('LogFileDownloadIndex');
        Route::delete('/log-file-download/hapus/{id}', [LogDownloadFileController::class, 'hapus'])->name('LogFileDownloadHapus');

        // API RUMAH SEWA (SIP-KAWAN)
        Route::get('/rumah-sewa', [RumahSewaController::class, 'index'])->name('rumahSewaIndex');

        // E-WALIDATA
        Route::get('/e-walidata', [EwalidataController::class, 'index'])->name('EwalidataIndex');
        Route::get('/e-walidata/get', [EwalidataController::class, 'getEwaliData'])->name('GetEwalidata');
        Route::get('/e-walidata/update', [EwalidataController::class, 'UpdateEwaliData'])->name('UpdateEwalidata');
        Route::get('/e-walidata/filter', [EwalidataController::class, 'filterEwalidata'])->name('EwalidataFilter');

        // PROFIL
        Route::get('/profil', [AdminController::class, 'profil'])->name('profile.index');
        Route::put('/profil/edit/{uuid}', [AdminController::class, 'edit_profil'])->name('profile.edit');
        Route::put('/profil/edit-username/{uuid}', [AdminController::class, 'edit_username'])->name('profile.edit.username');
        Route::put('/profil/edit-password/{uuid}', [AdminController::class, 'edit_password'])->name('profile.edit.password');

        // BIDANG URUSAN
        Route::get('/bidang-urusan/', [BidangUrusanController::class, 'index'])->name('bidangUrusanIndex');
        Route::post('/bidang-urusan/simpan', [BidangUrusanController::class, 'store'])->name('bidangUrusanSimpan');
        Route::post('/bidang-urusan/edit', [BidangUrusanController::class, 'edit'])->name('bidangUrusanEdit');
        Route::put('/bidang-urusan/edit/{id}', [BidangUrusanController::class, 'update'])->name('bidangUrusanUpdate');
        Route::delete('/bidang-urusan/hapus/{id}', [BidangUrusanController::class, 'destroy'])->name('bidangUrusanHapus');

        // SKPD
        Route::resource('skpd', SkpdController::class);
        Route::post('/skpd/edit', [SkpdController::class, 'edit'])->name('skpd_edit');
        Route::post('/skpd/tambah/akun', [SkpdController::class, 'tambah_akun'])->name('skpd_tambah_akun');
        Route::post('/skpd/edit/akun', [SkpdController::class, 'edit_akun'])->name('skpd_edit_akun');
        Route::put('/skpd/edit/akun/{id}', [SkpdController::class, 'update_akun'])->name('skpd_update_akun');
        Route::delete('/skpd/hapus/akun/{id}', [SkpdController::class, 'hapus_akun'])->name('skpd_hapus_akun');
        Route::get('/skpd/reset-password/{id}', [SkpdController::class, 'reset_password_akun'])->name('skpd_reset_password_akun');

        // COBA KELOLA MENU DINAMIS //

         // Definisi Operasional
         Route::post('definisi-operasional/simpan/{id}', [DefinisiOperasionalController::class, 'simpan'])->name('definisi_operasional_simpan');
         Route::post('definisi-operasional/edit', [DefinisiOperasionalController::class, 'edit'])->name('definisi_operasional_edit');
         Route::put('definisi-operasional/update/{id}/{jenis_data_id}', [DefinisiOperasionalController::class, 'update'])->name('definisi_operasional_update');
         Route::delete('definisi-operasional/hapus/{id}', [DefinisiOperasionalController::class, 'hapus'])->name('definisi_operasional_hapus');

        // Jenis Data
        Route::get('jenis-data/', [JenisDataController::class, 'index'])->name('jenis_data');
        Route::get('jenis-data/tambah', [JenisDataController::class, 'tambah'])->name('jenis_data_tambah');
        Route::post('jenis-data/simpan', [JenisDataController::class, 'simpan'])->name('jenis_data_simpan');
        Route::get('jenis-data/edit/{id}', [JenisDataController::class, 'edit'])->name('jenis_data_edit');
        Route::put('jenis-data/update/{id}', [JenisDataController::class, 'update'])->name('jenis_data_update');
        Route::delete('jenis-data/hapus/{id}', [JenisDataController::class, 'hapus'])->name('jenis_data_hapus');

        // Attribute jenis data
        Route::get('jenis-data/attribute/{jenis_data_id}', [AttributeController::class, 'index'])->name('attribute');
        Route::post('jenis-data/attribute/simpan/{jenis_data_id}', [AttributeController::class, 'simpan'])->name('attribute_simpan');
        Route::post('jenis-data/attribute/edit', [AttributeController::class, 'edit'])->name('attribute_edit');
        Route::put('jenis-data/attribute/update/{id}', [AttributeController::class, 'update'])->name('attribute_update');
        Route::delete('jenis-data/attribute/hapus/{id}', [AttributeController::class, 'hapus'])->name('attribute_hapus');

        // Detail Attribute jenis data
        Route::post('jenis-data/attribute/detail/simpan/{attribute_id}', [AttributeDetailController::class, 'simpan'])->name('attribute_detail_simpan');
        Route::post('jenis-data/attribute/detail/edit', [AttributeDetailController::class, 'edit'])->name('attribute_detail_edit');
        Route::put('jenis-data/attribute/detail/update/{id}/{attribute_id}', [AttributeDetailController::class, 'update'])->name('attribute_detail_update');
        Route::delete('jenis-data/attribute/detail/hapus/{id}', [AttributeDetailController::class, 'hapus'])->name('attribute_detail_hapus');


        // Input Data Statistik
        Route::get('jenis-data/data-statistik/{jenis_data_id}', [DataStatistikController::class, 'index'])->name('data_statistik');
        Route::get('jenis-data/data-statistik/tambah/{jenis_data_id}', [DataStatistikController::class, 'tambah'])->name('data_statistik_tambah');
        Route::post('jenis-data/data-statistik/simpan/{attribute_detail_id}', [DataStatistikController::class, 'simpan'])->name('data_statistik_simpan');
        Route::get('jenis-data/data-statistik/edit/{jenis_data_uuid}/{kode_input}', [DataStatistikController::class, 'edit'])->name('data_statistik_edit');
        Route::put('jenis-data/data-statistik/update/{jenis_data_uuid}/{kode_input}', [DataStatistikController::class, 'update'])->name('data_statistik_update');
        Route::delete('jenis-data/data-statistik/hapus/{id}', [DataStatistikController::class, 'hapus'])->name('data_statistik_hapus');
        // Route::get('jenis-data/data-statistik/cetak/{id}', [DataStatistikController::class, 'cetak'])->name('data_statistik_cetak');

        // input setting tampil grafik
        Route::post('jenis-data/data-statistik/grafik/{jenis_data_id}', [DataStatistikController::class, 'simpan_grafik'])->name('data_statistik_simpan_grafik');
        Route::post('grafik/edit/', [DataStatistikController::class, 'edit_grafik'])->name('data_statistik_edit_grafik');
        Route::put('jenis-data/data-statistik/grafik/update/{id}', [DataStatistikController::class, 'update_grafik'])->name('data_statistik_update_grafik');
    });
});

Route::middleware(['user'])->group(function () {
    Route::prefix('user')->name('user.')->group(function () {

        Route::get('/', [UserController::class, 'index'])->name('index');

         // Definisi Operasional
         Route::post('definisi-operasional/simpan/{id}', [DefinisiOperasionalController::class, 'simpan'])->name('definisi_operasional_simpan');
         Route::post('definisi-operasional/edit', [DefinisiOperasionalController::class, 'edit'])->name('definisi_operasional_edit');
         Route::put('definisi-operasional/update/{id}/{jenis_data_id}', [DefinisiOperasionalController::class, 'update'])->name('definisi_operasional_update');
         Route::delete('definisi-operasional/hapus/{id}', [DefinisiOperasionalController::class, 'hapus'])->name('definisi_operasional_hapus');

        // PROFIL
        Route::get('/profil', [UserController::class, 'profil'])->name('profile.index');
        Route::put('/profil/edit/{uuid}', [UserController::class, 'edit_profil'])->name('profile.edit');
        Route::put('/profil/edit-username/{uuid}', [UserController::class, 'edit_username'])->name('profile.edit.username');
        Route::put('/profil/edit-password/{uuid}', [UserController::class, 'edit_password'])->name('profile.edit.password');

        // JENIS DATA
        Route::get('jenis-data/', [JenisDataUserController::class, 'index'])->name('jenis_data');
        Route::get('jenis-data/tambah', [JenisDataUserController::class, 'tambah'])->name('jenis_data_tambah');
        Route::post('jenis-data/simpan', [JenisDataUserController::class, 'simpan'])->name('jenis_data_simpan');
        Route::get('jenis-data/edit/{id}', [JenisDataUserController::class, 'edit'])->name('jenis_data_edit');
        Route::put('jenis-data/update/{id}', [JenisDataUserController::class, 'update'])->name('jenis_data_update');
        Route::delete('jenis-data/hapus/{id}', [JenisDataUserController::class, 'hapus'])->name('jenis_data_hapus');

        // Attribute jenis data
        Route::get('jenis-data/attribute/{jenis_data_id}', [AttributeUserController::class, 'index'])->name('attribute');
        Route::post('jenis-data/attribute/simpan/{jenis_data_id}', [AttributeUserController::class, 'simpan'])->name('attribute_simpan');
        Route::post('jenis-data/attribute/edit', [AttributeUserController::class, 'edit'])->name('attribute_edit');
        Route::put('jenis-data/attribute/update/{id}', [AttributeUserController::class, 'update'])->name('attribute_update');
        Route::delete('jenis-data/attribute/hapus/{id}', [AttributeUserController::class, 'hapus'])->name('attribute_hapus');

        // Detail Attribute jenis data
        Route::post('jenis-data/attribute/detail/simpan/{attribute_id}', [AttributeDetailUserController::class, 'simpan'])->name('attribute_detail_simpan');
        Route::post('jenis-data/attribute/detail/edit', [AttributeDetailUserController::class, 'edit'])->name('attribute_detail_edit');
        Route::put('jenis-data/attribute/detail/update/{id}/{attribute_id}', [AttributeDetailUserController::class, 'update'])->name('attribute_detail_update');
        Route::delete('jenis-data/attribute/detail/hapus/{id}', [AttributeDetailUserController::class, 'hapus'])->name('attribute_detail_hapus');


        // Input Data Statistik
        Route::get('jenis-data/data-statistik/{jenis_data_id}', [DataStatistikUserController::class, 'index'])->name('data_statistik');
        Route::get('jenis-data/data-statistik/tambah/{jenis_data_id}', [DataStatistikUserController::class, 'tambah'])->name('data_statistik_tambah');
        Route::post('jenis-data/data-statistik/simpan/{attribute_detail_id}', [DataStatistikUserController::class, 'simpan'])->name('data_statistik_simpan');
        Route::get('jenis-data/data-statistik/edit/{jenis_data_uuid}/{kode_input}', [DataStatistikUserController::class, 'edit'])->name('data_statistik_edit');
        Route::put('jenis-data/data-statistik/update/{jenis_data_uuid}/{kode_input}', [DataStatistikUserController::class, 'update'])->name('data_statistik_update');
        Route::delete('jenis-data/data-statistik/hapus/{id}', [DataStatistikUserController::class, 'hapus'])->name('data_statistik_hapus');
        Route::get('jenis-data/data-statistik/cetak/{id}', [DataStatistikUserController::class, 'cetak'])->name('data_statistik_cetak');

        // input setting tampil grafik
        Route::post('jenis-data/data-statistik/grafik/{jenis_data_id}', [DataStatistikUserController::class, 'simpan_grafik'])->name('data_statistik_simpan_grafik');
        Route::post('grafik/edit/', [DataStatistikUserController::class, 'edit_grafik'])->name('data_statistik_edit_grafik');
        Route::put('jenis-data/data-statistik/grafik/update/{id}', [DataStatistikUserController::class, 'update_grafik'])->name('data_statistik_update_grafik');
    });
});
