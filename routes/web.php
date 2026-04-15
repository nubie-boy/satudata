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
    BpsController,
    DataKesehatanController,
    DataStatistikBpsController,
    DataStatistikUserController,
    DataStatistikWalidataPendukungController,
    EwalidataController,
    LandingController,
    DefinisiOperasionalController,
    InfoGrafisController,
    JadwalRilisStatistikController,
    KritikSaranController,
    LaporanController,
    LogDownloadFileController,
    NotifikasiController,
    PublikasiController,
    RendukAdminController,
    RendukBpsController,
    RendukUserController,
    RendukWalidataPendukungController,
    RumahSewaController,
    UserBpsController,
    WalidataController,
    WalidataPendukungController
};
use App\Http\Middleware\HasValidCaptcha;
use App\Models\DataStatistik;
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



// Route::middleware(['throttle:60,1'])->group(function () {});


Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/pagination', [LandingController::class, 'fetch_data']);
Route::get('/log-in', [LoginController::class, 'index'])->name('login');
Route::post('/login/ceklogin', [LoginController::class, 'ceklogin'])->name('ceklogin');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/data-statistik/{id}', [LandingController::class, 'data_statistik'])->name('landing.data.statistik');
Route::get('/data-unit-kerja/{id}', [LandingController::class, 'skpd'])->name('landing.data.skpd');
Route::get('/tabel-data-statistik', [LandingController::class, 'tabel_data_statistik'])->name('landing.tabel_data_statistik');
Route::get('/tabel-data-unit-kerja', [LandingController::class, 'tabel_data_skpd'])->name('landing.tabel_data_unit_kerja');
Route::get('/tema-data/{id}', [LandingController::class, 'tema_data'])->name('landing.tema_data');

// PUBLIC
// Route::post('/pdf/{uuid}', [LaporanController::class, 'pdf'])->name('pdf')->middleware(HasValidCaptcha::class);
Route::post('/pdf/{uuid}', [LaporanController::class, 'pdf'])->name('pdf');
Route::post('/excel', [LaporanController::class, 'excel'])->name('excel');
Route::post('/csv', [LaporanController::class, 'csv'])->name('csv');
Route::post('/json/{uuid}', [LaporanController::class, 'json'])->name('json');

// KHUSUS BAGIAN ADMIN DAN USER LAIN NYA YANG LOGIN (INTERNAL)
Route::get('/get/pdf/{uuid}', [LaporanController::class, 'get_pdf'])->name('get_pdf');
Route::get('/get/excel/{uuid}', [LaporanController::class, 'get_excel'])->name('get_excel');
Route::get('/get/csv/{uuid}', [LaporanController::class, 'get_csv'])->name('get_csv');
Route::get('/get/json/{uuid}', [LaporanController::class, 'get_json'])->name('get_json');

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
Route::get('/publikasi/cari-data-publikasi', [LandingController::class, 'publikasi_cari'])->name('publikasiCari');

// INFOGRAFIS
Route::get('/infografis', [LandingController::class, 'infografis'])->name('infografisIndex');
Route::post('/infografis/view', [LandingController::class, 'infografis_view'])->name('infografisView');
Route::post('/infografis/download', [LandingController::class, 'infografis_download'])->name('infografisDownload');
Route::get('/infografis/cari-data-infografis', [LandingController::class, 'infografis_cari'])->name('infografisCari');

// KRITIK SARAN
Route::post('/kritik-saran/simpan', [LandingController::class, 'kritik_saran'])->name('kritikSaranSimpan');

// DATA KESEHATAN
// Route::get('/data-kesehatan', [LandingController::class, 'data_kesehatan'])->name('dataKesehatanIndex');
// Route::get('/data-kesehatan/detail/{id}', [LandingController::class, 'data_kesehatan_detail'])->name('dataKesehatanDetail');
// Route::post('/data-kesehatan/view', [LandingController::class, 'data_kesehatan_view'])->name('dataKesehatanView');


// API UNTUK DOWNLOAD DATA
Route::get('/api/unduh/excel/{jenis_data_id}', [LandingController::class, 'apiUnduhExcel'])->name('landing.apiUnduhExcelIndex');
Route::get('/api/unduh/csv/{jenis_data_id}', [LandingController::class, 'apiUnduhCsv'])->name('landing.apiUnduhCsv');

// HAPUS NOTIFIKASI
Route::delete('notifikasi/hapus/{id}', [NotifikasiController::class, 'hapus'])->name('hapusNotif');

// CARI DATA STATISTIK
Route::get('/cari-data-statistik', [LandingController::class, 'cari'])->name('landing.cari');

// JADWAL RILIS STATISTIK
Route::get('/jadwal-rilis-statistik', [LandingController::class, 'jadwal_rilis_statistik'])->name('landing.jadwalRilisStatistik.index');


// DOWNLOAD EWALIDATA
Route::post('/ewalidata/unduh/excel', [LandingController::class, 'unduhEwalidataExcel'])->name('landing.unduhEwalidataExcel');
Route::post('/ewalidata/unduh/csv', [LandingController::class, 'unduhEwalidataCsv'])->name('landing.unduhEwalidataCsv');
Route::post('/ewalidata/unduh/json', [LandingController::class, 'unduhEwalidataJson'])->name('landing.unduhEwalidataJson');

// DATA RENDUK
Route::get('/renduk', [LandingController::class, 'renduk_index'])->name('landing.renduk.index');
Route::get('/renduk/filter_', [LandingController::class, 'filter_renduk'])->name('landing.rendukFilter.index');


// SUPERADMIN (WALIDATA)
Route::middleware(['admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('adminIndex');

        Route::post('/datastatistik/import', [DataStatistikController::class, 'import'])->name('dataStatistikImport');

        // RENDUK
        Route::get('/renduk', [RendukAdminController::class, 'index'])->name('rendukIndex');
        Route::get('renduk/search_', [RendukAdminController::class, 'index_cari'])->name('rendukCari');
        Route::get('/renduk/tarikdataskpd', [RendukAdminController::class, 'tarikDataSkpd'])->name('renduktarikDataSkpd');
        Route::get('/renduk/detail/{id}', [RendukAdminController::class, 'detail'])->name('rendukDetail');
        Route::post('/renduk/detail/simpan', [RendukAdminController::class, 'simpan'])->name('rendukSimpan');
        Route::put('/renduk/detail/update', [RendukAdminController::class, 'update'])->name('rendukUpdate');
        Route::delete('/renduk/detail/hapus/{id}', [RendukAdminController::class, 'hapus'])->name('rendukHapus');
        Route::delete('/renduk/detail/hapusSemua/{id}', [RendukAdminController::class, 'hapusSemua'])->name('rendukHapusSemua');

        Route::post('/renduk/verifikasi', [RendukAdminController::class, 'verifikasi'])->name('rendukVerifikasi');
        Route::post('/renduk/batal-verifikasi', [RendukAdminController::class, 'batal_verifikasi'])->name('rendukBatalVerifikasi');
        Route::post('/renduk/reset-verifikasi', [RendukAdminController::class, 'reset_verifikasi'])->name('rendukResetVerifikasi');
        Route::post('/renduk/publish', [RendukAdminController::class, 'publish'])->name('rendukPublish');
        Route::post('/renduk/publish/batal', [RendukAdminController::class, 'batal_publish'])->name('rendukBatalPublish');

        Route::get('/grafikDownloadData/{tahun}', [AdminController::class, 'grafikDownloadData'])->name('grafikDownloadData');

        // MUAT DATA TIPE TERTENTU DI ATTRIBUTE DATA STATISTIK
        Route::get('/jenis-data/data-statistik/tipe/muat-data-update/{uuid}', [DataStatistikController::class, 'muat_data_tipe_update'])->name('muatDataTipe');


        // CATATAN
        Route::post('data-statistik/catatan/edit', [JenisDataController::class, 'edit_catatan'])->name('editCatatan');
        Route::put('data-statistik/catatan/update/{uuid}', [JenisDataController::class, 'update_catatan'])->name('updateCatatan');

        // JADWAL RILIS STATISTIK
        Route::get('/jadwal-rilis-statistik', [JadwalRilisStatistikController::class, 'index'])->name('jadwalRilisStatistikIndex');
        Route::get('/jadwal-rilis-statistik/tambah', [JadwalRilisStatistikController::class, 'tambah'])->name('jadwalRilisStatistikTambah');
        Route::post('/jadwal-rilis-statistik/tambah', [JadwalRilisStatistikController::class, 'simpan'])->name('jadwalRilisStatistikSimpan');
        Route::get('/jadwal-rilis-statistik/edit/{id}', [JadwalRilisStatistikController::class, 'edit'])->name('jadwalRilisStatistikEdit');
        Route::put('/jadwal-rilis-statistik/edit/{id}', [JadwalRilisStatistikController::class, 'update'])->name('jadwalRilisStatistikUpdate');
        Route::delete('/jadwal-rilis-statistik/hapus/{id}', [JadwalRilisStatistikController::class, 'hapus'])->name('jadwalRilisStatistikHapus');


        Route::get('/copy-def-op', [AdminController::class, 'copyDefOp'])->name('copyDefOp');

        // RESET SEMUA PASSWORD USER (KECUALI SUPERADMIN) MENJADI = banjarmasin
        Route::get('/reset-all-password', [AdminController::class, 'reset_all_password'])->name('resetAllPassword');

        // iNSERT KE VERIFIKASI
        Route::get('/insert-verifikasi', [AdminController::class, 'insertVerif'])->name('insertVerif');

        // HALAMAN NOTIFIKASI
        Route::get('notifikasi', [NotifikasiController::class, 'index_admin'])->name('indexNotif');

        // PUBLISH DATA STATISTIK
        Route::post('publish', [WalidataController::class, 'publish'])->name('publish');
        Route::post('publish/batal', [WalidataController::class, 'batalPublish'])->name('batalPublish');

        // VERIFIKASI DATA STATISTIK
        Route::post('verifikasi', [DataStatistikController::class, 'verifikasi'])->name('verifikasi');
        Route::post('verifikasi/batal', [DataStatistikController::class, 'batal_verifikasi'])->name('batal_verifikasi');

        // RESET VERIFIKASI
        Route::post('verifikasi/reset', [DataStatistikController::class, 'reset_verifikasi'])->name('reset_verifikasi');

         // MENU WALIDATA (PROSES VERIFIKASI DATA STATISTIK)
         Route::get('walidata/', [WalidataController::class, 'index'])->name('walidataIndex');
         Route::get('walidata/search_', [WalidataController::class, 'index_cari'])->name('walidataCari');

         Route::get('walidata/perlu-verifikasi', [WalidataController::class, 'index_perlu_verifikasi'])->name('walidataIndexPerluVerifikasi');
         Route::get('walidata/perlu-verifikasi/search_', [WalidataController::class, 'index_cari_perlu_verifikasi'])->name('walidataCariPerluVerifikasi');

         Route::get('walidata/publish', [WalidataController::class, 'index_publish'])->name('walidataIndexPublish');
         Route::get('walidata/publish/search_', [WalidataController::class, 'index_publish_cari'])->name('walidataIndexPublishCari');

         Route::get('walidata/belum-publish', [WalidataController::class, 'index_belum_publish'])->name('walidataIndexBelumPublish');
         Route::get('walidata/belum-publish/search_', [WalidataController::class, 'index_belum_publish_cari'])->name('walidataIndexBelumPublishCari');

         // DATA USER WALIDATA PENDUKUNG (SEKRETARIS SKPD)
         Route::get('walidataPendukung/', [WalidataPendukungController::class, 'index'])->name('walidataPendukungIndex');
         Route::post('walidataPendukung/simpan', [WalidataPendukungController::class, 'store'])->name('walidataPendukungSimpan');
         Route::post('walidataPendukung/edit', [WalidataPendukungController::class, 'edit'])->name('walidataPendukungEdit');
         Route::put('walidataPendukung/update/{id}', [WalidataPendukungController::class, 'update'])->name('walidataPendukungUpdate');
         Route::delete('walidataPendukung/hapus/{id}', [WalidataPendukungController::class, 'destroy'])->name('walidataPendukungHapus');
         Route::get('walidataPendukung/reset/{id}', [WalidataPendukungController::class, 'reset'])->name('walidataPendukungReset');

         // DATA USER BPS
         Route::get('userBps/', [UserBpsController::class, 'index'])->name('userBpsIndex');
         Route::get('userBps/tambah', [UserBpsController::class, 'tambah'])->name('userBpsTambah');
         Route::post('userBps/simpan', [UserBpsController::class, 'store'])->name('userBpsSimpan');
         Route::post('userBps/edit', [UserBpsController::class, 'edit'])->name('userBpsEdit');
         Route::put('userBps/update/{id}', [UserBpsController::class, 'update'])->name('userBpsUpdate');
         Route::delete('userBps/hapus/{id}', [UserBpsController::class, 'destroy'])->name('userBpsHapus');
         Route::get('userBps/reset/{id}', [UserBpsController::class, 'reset'])->name('userBpsReset');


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
        Route::get('log-file-download/search_', [LogDownloadFileController::class, 'index_cari'])->name('LogFileDownloadCari');
        Route::delete('/log-file-download/hapus/{id}', [LogDownloadFileController::class, 'hapus'])->name('LogFileDownloadHapus');
        Route::get('/log-file-download/excel', [LogDownloadFileController::class, 'excel'])->name('LogFileDownloadIndex.excel');

        // API RUMAH SEWA (SIP-KAWAN)
        Route::get('/rumah-sewa', [RumahSewaController::class, 'index'])->name('rumahSewaIndex');

        // E-WALIDATA
        Route::get('/e-walidata', [EwalidataController::class, 'index'])->name('EwalidataIndex');
        Route::get('/e-walidata/get/{tahun}', [EwalidataController::class, 'getEwaliData'])->name('GetEwalidata');
        Route::get('/e-walidata/update', [EwalidataController::class, 'UpdateEwaliData'])->name('UpdateEwalidata');
        Route::get('/e-walidata/filter', [EwalidataController::class, 'filterEwalidata'])->name('EwalidataFilter');

        // PROFIL
        Route::get('/profil', [AdminController::class, 'profil'])->name('profile.index');
        Route::put('/profil/edit/{uuid}', [AdminController::class, 'edit_profil'])->name('profile.edit');
        Route::put('/profil/edit-username/{uuid}', [AdminController::class, 'edit_username'])->name('profile.edit.username');
        Route::put('/profil/edit-password/{uuid}', [AdminController::class, 'edit_password'])->name('profile.edit.password');

        // BIDANG URUSAN
        Route::get('/tema/', [BidangUrusanController::class, 'index'])->name('bidangUrusanIndex');
        Route::post('/tema/simpan', [BidangUrusanController::class, 'store'])->name('bidangUrusanSimpan');
        Route::post('/tema/edit', [BidangUrusanController::class, 'edit'])->name('bidangUrusanEdit');
        Route::put('/tema/edit/{id}', [BidangUrusanController::class, 'update'])->name('bidangUrusanUpdate');
        Route::delete('/tema/hapus/{id}', [BidangUrusanController::class, 'destroy'])->name('bidangUrusanHapus');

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
         Route::put('definisi-operasional/update/{id}', [DefinisiOperasionalController::class, 'update'])->name('definisi_operasional_update');
         Route::delete('definisi-operasional/hapus/{id}', [DefinisiOperasionalController::class, 'hapus'])->name('definisi_operasional_hapus');

        // Jenis Data
        Route::get('jenis-data/', [JenisDataController::class, 'index'])->name('jenis_data');
        Route::get('jenis-data/search_', [JenisDataController::class, 'index_cari'])->name('jenis_data_cari');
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
        Route::post('jenis-data/attribute/urutkan', [AttributeController::class, 'urutkan'])->name('attribute_urutkan');

        // Detail Attribute jenis data
        Route::post('jenis-data/attribute/detail/simpan/{attribute_id}', [AttributeDetailController::class, 'simpan'])->name('attribute_detail_simpan');
        Route::post('jenis-data/attribute/detail/edit', [AttributeDetailController::class, 'edit'])->name('attribute_detail_edit');
        Route::put('jenis-data/attribute/detail/update/{id}/{attribute_id}', [AttributeDetailController::class, 'update'])->name('attribute_detail_update');
        Route::delete('jenis-data/attribute/detail/hapus/{id}', [AttributeDetailController::class, 'hapus'])->name('attribute_detail_hapus');


        // Input Data Statistik
        Route::get('jenis-data/data-statistik/{jenis_data_id}', [DataStatistikController::class, 'index'])->name('data_statistik');
        // Route::get('jenis-data/data-statistik/tambah/{jenis_data_id}', [DataStatistikController::class, 'tambah'])->name('data_statistik_tambah');
        Route::post('jenis-data/data-statistik/simpan/{attribute_detail_id}', [DataStatistikController::class, 'simpan'])->name('data_statistik_simpan');
        Route::get('jenis-data/data-statistik/edit/{jenis_data_uuid}/{kode_input}', [DataStatistikController::class, 'edit'])->name('data_statistik_edit');
        Route::put('jenis-data/data-statistik/update/{jenis_data_id}', [DataStatistikController::class, 'update'])->name('data_statistik_update');
        // Route::put('jenis-data/data-statistik/update/{jenis_data_uuid}/{kode_input}', [DataStatistikController::class, 'update'])->name('data_statistik_update');
        Route::delete('jenis-data/data-statistik/hapus/{id}', [DataStatistikController::class, 'hapus'])->name('data_statistik_hapus');
        // Route::get('jenis-data/data-statistik/cetak/{id}', [DataStatistikController::class, 'cetak'])->name('data_statistik_cetak');
        
        Route::post('jenis-data/data-statistik/urutkan/{id}', [DataStatistikController::class, 'urutkan'])->name('data_statistik_urutkan');
        Route::delete('jenis-data/data-statistik/hapus_semua/{id}', [DataStatistikController::class, 'hapusSemua'])->name('data_statistik_hapus_semua');

        // input setting tampil grafik
        Route::post('jenis-data/data-statistik/grafik/{jenis_data_id}', [DataStatistikController::class, 'simpan_grafik'])->name('data_statistik_simpan_grafik');
        Route::post('grafik/edit/', [DataStatistikController::class, 'edit_grafik'])->name('data_statistik_edit_grafik');
        Route::put('jenis-data/data-statistik/grafik/update/{id}', [DataStatistikController::class, 'update_grafik'])->name('data_statistik_update_grafik');
    });
});



// SKPD (PRODUSEN DATA)
Route::middleware(['user'])->group(function () {
    Route::prefix('user')->name('user.')->group(function () {

        Route::get('/', [UserController::class, 'index'])->name('index');


        Route::post('/datastatistik/import', [DataStatistikUserController::class, 'import'])->name('dataStatistikImport');

        // RENDUK
        Route::get('/renduk', [RendukUserController::class, 'index'])->name('rendukIndex');
        Route::put('/renduk/update', [RendukUserController::class, 'update'])->name('rendukUpdate');
        Route::post('/renduk/ajukan', [RendukUserController::class, 'ajukan'])->name('rendukAjukan');

        // MUAT DATA TIPE TERTENTU DI ATTRIBUTE DATA STATISTIK
        // Route::get('/jenis-data/data-statistik/tipe/muat-data/{uuid}', [DataStatistikUserController::class, 'muat_data_tipe'])->name('muatDataTipe');

        // HALAMAN NOTIFIKASI
        Route::get('notifikasi', [NotifikasiController::class, 'index_user'])->name('indexNotif');

        // AJUKAN DATA STATISTIK
        Route::post('ajukan', [JenisDataUserController::class, 'ajukan'])->name('ajukan');

        // CATATAN
        Route::post('data-statistik/catatan/edit', [JenisDataUserController::class, 'edit_catatan'])->name('editCatatan');
        Route::put('data-statistik/catatan/update/{uuid}', [JenisDataUserController::class, 'update_catatan'])->name('updateCatatan');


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
        Route::put('jenis-data/data-statistik/update/{jenis_data_uuid}', [DataStatistikUserController::class, 'update'])->name('data_statistik_update');
        Route::delete('jenis-data/data-statistik/hapus/{id}', [DataStatistikUserController::class, 'hapus'])->name('data_statistik_hapus');
        Route::get('jenis-data/data-statistik/cetak/{id}', [DataStatistikUserController::class, 'cetak'])->name('data_statistik_cetak');

        Route::post('jenis-data/data-statistik/urutkan/{id}', [DataStatistikUserController::class, 'urutkan'])->name('data_statistik_urutkan');
        Route::delete('jenis-data/data-statistik/hapus_semua/{id}', [DataStatistikUserController::class, 'hapusSemua'])->name('data_statistik_hapus_semua');


        // input setting tampil grafik
        Route::post('jenis-data/data-statistik/grafik/{jenis_data_id}', [DataStatistikUserController::class, 'simpan_grafik'])->name('data_statistik_simpan_grafik');
        Route::post('grafik/edit/', [DataStatistikUserController::class, 'edit_grafik'])->name('data_statistik_edit_grafik');
        Route::put('jenis-data/data-statistik/grafik/update/{id}', [DataStatistikUserController::class, 'update_grafik'])->name('data_statistik_update_grafik');
    });
});



// WALIDATA PENDUKUNG
Route::middleware(['walidataPendukung'])->group(function () {
    Route::prefix('walidataPendukung')->name('walidataPendukung.')->group(function () {

        Route::get('/', [WalidataPendukungController::class, 'index'])->name('index');
        Route::get('search_', [WalidataPendukungController::class, 'index_cari'])->name('statistikCari');
        Route::get('perlu-verifikasi', [WalidataPendukungController::class, 'index_perlu_verifikasi'])->name('indexPerluVerifikasi');
        Route::get('perlu-verifikasi/search_', [WalidataPendukungController::class, 'index_cari_perlu_verifikasi'])->name('statistikCariPerluVerifikasi');


        // RENDUK
        Route::get('/renduk', [RendukWalidataPendukungController::class, 'index'])->name('rendukIndex');
        Route::post('/renduk/verifikasi', [RendukWalidataPendukungController::class, 'verifikasi'])->name('rendukVerifikasi');
        Route::post('/renduk/batal-verifikasi', [RendukWalidataPendukungController::class, 'batal_verifikasi'])->name('rendukBatalVerifikasi');

        // HALAMAN NOTIFIKASI
        Route::get('notifikasi', [NotifikasiController::class, 'index_wp'])->name('indexNotif');

        // PROFIL
        Route::get('/profil', [WalidataPendukungController::class, 'profil'])->name('profile.index');
        Route::put('/profil/edit/{uuid}', [WalidataPendukungController::class, 'edit_profil'])->name('profile.edit');
        Route::put('/profil/edit-username/{uuid}', [WalidataPendukungController::class, 'edit_username'])->name('profile.edit.username');
        Route::put('/profil/edit-password/{uuid}', [WalidataPendukungController::class, 'edit_password'])->name('profile.edit.password');

        // DATA STATISTIK
        Route::get('data-statistik/{jenis_data_id}', [DataStatistikWalidataPendukungController::class, 'index'])->name('data_statistik');

        // VERIFIKASI DATA STATISTIK
        Route::post('verifikasi', [DataStatistikWalidataPendukungController::class, 'verifikasi'])->name('verifikasi');
        Route::post('verifikasi/batal', [DataStatistikWalidataPendukungController::class, 'batal_verifikasi'])->name('batal_verifikasi');
    
    });
});



// BPS
Route::middleware(['bps'])->group(function () {
    Route::prefix('bps')->name('bps.')->group(function () {

        Route::get('/', [BpsController::class, 'index'])->name('index');
        Route::get('search_', [BpsController::class, 'index_cari'])->name('statistikCari');
        Route::get('perlu-verifikasi', [BpsController::class, 'index_perlu_verifikasi'])->name('indexPerluVerifikasi');
        Route::get('perlu-verifikasi/search_', [BpsController::class, 'index_cari_perlu_verifikasi'])->name('statistikCariPerluVerifikasi');

        // RENDUK
        Route::get('/renduk', [RendukBpsController::class, 'index'])->name('rendukIndex');
        Route::get('renduk/search_', [RendukBpsController::class, 'index_cari'])->name('rendukCari');
        Route::get('/renduk/detail/{id}', [RendukBpsController::class, 'detail'])->name('rendukDetail');
        Route::post('/renduk/verifikasi', [RendukBpsController::class, 'verifikasi'])->name('rendukVerifikasi');
        Route::post('/renduk/batal-verifikasi', [RendukBpsController::class, 'batal_verifikasi'])->name('rendukBatalVerifikasi');
        
        // HALAMAN NOTIFIKASI
        Route::get('notifikasi', [NotifikasiController::class, 'index_bps'])->name('indexNotif');

        // PROFIL
        Route::get('/profil', [BpsController::class, 'profil'])->name('profile.index');
        Route::put('/profil/edit-username/{id}', [BpsController::class, 'edit_username'])->name('profile.edit.username');
        Route::put('/profil/edit-password/{id}', [BpsController::class, 'edit_password'])->name('profile.edit.password');

        // DATA STATISTIK
        Route::get('data-statistik/{jenis_data_id}', [DataStatistikBpsController::class, 'index'])->name('data_statistik');

        // VERIFIKASI DATA STATISTIK
        Route::post('verifikasi', [DataStatistikBpsController::class, 'verifikasi'])->name('verifikasi');
        Route::post('verifikasi/batal', [DataStatistikBpsController::class, 'batal_verifikasi'])->name('batal_verifikasi');
    
    });
});
