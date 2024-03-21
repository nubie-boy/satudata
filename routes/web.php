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
    DataStatistikUserController,
    EwalidataController,
    LandingController,
    LaporanController
};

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

Route::get('/pdf/{uuid}', [LaporanController::class, 'pdf'])->name('pdf');
Route::post('/excel', [LaporanController::class, 'excel'])->name('excel');

Route::get('/demografi', [LandingController::class, 'demografi'])->name('demografi');
Route::get('/pariwisata', [LandingController::class, 'pariwisata'])->name('pariwisata');
Route::get('/pendidikan', [LandingController::class, 'pendidikan'])->name('pendidikan');

// EWALIDATA LANDING
Route::get('/e-walidata', [LandingController::class, 'ewalidata'])->name('EwalidataIndex');
Route::get('/e-walidata/filter', [LandingController::class, 'filterEwalidata'])->name('EwalidataFilter');

Route::middleware(['admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('adminIndex');

        // BIDANG URUSAN TARIKAN SIPD
        Route::get('/bidangurusansipd', [EwalidataController::class, 'getBidangUrusan'])->name('getBidangUrusanSipd');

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

        // DPRD
        // Jumlah Anggota DPRD Menurut Asal Partai Politik dan Jenis Kelamin di Kota Banjarmasin
        Route::get('dprd/jml-anggota-pp-jk/', [DprdController::class, 'jml_anggota_pp_jk'])->name('dprd.jml_anggota_pp_jk');
        Route::get('dprd/jml-anggota-pp-jk/tambah', [DprdController::class, 'jml_anggota_pp_jk_tambah'])->name('dprd.jml_anggota_pp_jk_tambah');
        Route::post('dprd/jml-anggota-pp-jk/simpan', [DprdController::class, 'jml_anggota_pp_jk_simpan'])->name('dprd.jml_anggota_pp_jk_simpan');
        Route::get('dprd/jml-anggota-pp-jk/edit/{id}', [DprdController::class, 'jml_anggota_pp_jk_edit'])->name('dprd.jml_anggota_pp_jk_edit');
        Route::put('dprd/jml-anggota-pp-jk/update/{id}', [DprdController::class, 'jml_anggota_pp_jk_update'])->name('dprd.jml_anggota_pp_jk_update');
        Route::delete('dprd/jml-anggota-pp-jk/hapus/{id}', [DprdController::class, 'jml_anggota_pp_jk_hapus'])->name('dprd.jml_anggota_pp_jk_hapus');


        // Jumlah Anggota DPRD Menurut Kelompok Umur dan Jenis Kelamin di Kota Banjarmasin
        Route::get('dprd/jml-anggota-umur-jk/', [DprdController::class, 'jml_anggota_umur_jk'])->name('dprd.jml_anggota_umur_jk');
        Route::get('dprd/jml-anggota-umur-jk/tambah', [DprdController::class, 'jml_anggota_umur_jk_tambah'])->name('dprd.jml_anggota_umur_jk_tambah');
        Route::post('dprd/jml-anggota-umur-jk/simpan', [DprdController::class, 'jml_anggota_umur_jk_simpan'])->name('dprd.jml_anggota_umur_jk_simpan');
        Route::get('dprd/jml-anggota-umur-jk/edit/{id}', [DprdController::class, 'jml_anggota_umur_jk_edit'])->name('dprd.jml_anggota_umur_jk_edit');
        Route::put('dprd/jml-anggota-umur-jk/update/{id}', [DprdController::class, 'jml_anggota_umur_jk_update'])->name('dprd.jml_anggota_umur_jk_update');
        Route::delete('dprd/jml-anggota-umur-jk/hapus/{id}', [DprdController::class, 'jml_anggota_umur_jk_hapus'])->name('dprd.jml_anggota_umur_jk_hapus');


        // Jumlah Anggota DPRD Menurut Kelompok Umur dan Jenis Kelamin di Kota Banjarmasin
        Route::get('dprd/jml-anggota-fraksi/', [DprdController::class, 'jml_anggota_fraksi'])->name('dprd.jml_anggota_fraksi');
        Route::get('dprd/jml-anggota-fraksi/tambah', [DprdController::class, 'jml_anggota_fraksi_tambah'])->name('dprd.jml_anggota_fraksi_tambah');
        Route::post('dprd/jml-anggota-fraksi/simpan', [DprdController::class, 'jml_anggota_fraksi_simpan'])->name('dprd.jml_anggota_fraksi_simpan');
        Route::get('dprd/jml-anggota-fraksi/edit/{id}', [DprdController::class, 'jml_anggota_fraksi_edit'])->name('dprd.jml_anggota_fraksi_edit');
        Route::put('dprd/jml-anggota-fraksi/update/{id}', [DprdController::class, 'jml_anggota_fraksi_update'])->name('dprd.jml_anggota_fraksi_update');
        Route::delete('dprd/jml-anggota-fraksi/hapus/{id}', [DprdController::class, 'jml_anggota_fraksi_hapus'])->name('dprd.jml_anggota_fraksi_hapus');


        // Jumlah Anggota DPRD Menurut Pendidikan dan Jenis Kelamin di Kota Banjarmasin 
        Route::get('dprd/jml-anggota-pendidikan/', [DprdController::class, 'jml_anggota_pendidikan'])->name('dprd.jml_anggota_pendidikan');
        Route::get('dprd/jml-anggota-pendidikan/tambah', [DprdController::class, 'jml_anggota_pendidikan_tambah'])->name('dprd.jml_anggota_pendidikan_tambah');
        Route::post('dprd/jml-anggota-pendidikan/simpan', [DprdController::class, 'jml_anggota_pendidikan_simpan'])->name('dprd.jml_anggota_pendidikan_simpan');
        Route::get('dprd/jml-anggota-pendidikan/edit/{id}', [DprdController::class, 'jml_anggota_pendidikan_edit'])->name('dprd.jml_anggota_pendidikan_edit');
        Route::put('dprd/jml-anggota-pendidikan/update/{id}', [DprdController::class, 'jml_anggota_pendidikan_update'])->name('dprd.jml_anggota_pendidikan_update');
        Route::delete('dprd/jml-anggota-pendidikan/hapus/{id}', [DprdController::class, 'jml_anggota_pendidikan_hapus'])->name('dprd.jml_anggota_pendidikan_hapus');


        // Jumlah Anggota DPRD Berdasarkan Komisi 
        Route::get('dprd/jml-anggota-komisi/', [DprdController::class, 'jml_anggota_komisi'])->name('dprd.jml_anggota_komisi');
        Route::get('dprd/jml-anggota-komisi/tambah', [DprdController::class, 'jml_anggota_komisi_tambah'])->name('dprd.jml_anggota_komisi_tambah');
        Route::post('dprd/jml-anggota-komisi/simpan', [DprdController::class, 'jml_anggota_komisi_simpan'])->name('dprd.jml_anggota_komisi_simpan');
        Route::get('dprd/jml-anggota-komisi/edit/{id}', [DprdController::class, 'jml_anggota_komisi_edit'])->name('dprd.jml_anggota_komisi_edit');
        Route::put('dprd/jml-anggota-komisi/update/{id}', [DprdController::class, 'jml_anggota_komisi_update'])->name('dprd.jml_anggota_komisi_update');
        Route::delete('dprd/jml-anggota-komisi/hapus/{id}', [DprdController::class, 'jml_anggota_komisi_hapus'])->name('dprd.jml_anggota_komisi_hapus');



        // Jumlah Rapat Paripurna DPRD 
        Route::get('dprd/jml-rapat-paripurna/', [DprdController::class, 'jml_rapat_paripurna'])->name('dprd.jml_rapat_paripurna');
        Route::get('dprd/jml-rapat-paripurna/tambah', [DprdController::class, 'jml_rapat_paripurna_tambah'])->name('dprd.jml_rapat_paripurna_tambah');
        Route::post('dprd/jml-rapat-paripurna/simpan', [DprdController::class, 'jml_rapat_paripurna_simpan'])->name('dprd.jml_rapat_paripurna_simpan');
        Route::get('dprd/jml-rapat-paripurna/edit/{id}', [DprdController::class, 'jml_rapat_paripurna_edit'])->name('dprd.jml_rapat_paripurna_edit');
        Route::put('dprd/jml-rapat-paripurna/update/{id}', [DprdController::class, 'jml_rapat_paripurna_update'])->name('dprd.jml_rapat_paripurna_update');
        Route::delete('dprd/jml-rapat-paripurna/hapus/{id}', [DprdController::class, 'jml_rapat_paripurna_hapus'])->name('dprd.jml_rapat_paripurna_hapus');


        // Jumlah Keputusan Insiatif DPRD 
        Route::get('dprd/jml-keputusan-inisiatif/', [DprdController::class, 'jml_keputusan_inisiatif'])->name('dprd.jml_keputusan_inisiatif');
        Route::get('dprd/jml-keputusan-inisiatif/tambah', [DprdController::class, 'jml_keputusan_inisiatif_tambah'])->name('dprd.jml_keputusan_inisiatif_tambah');
        Route::post('dprd/jml-keputusan-inisiatif/simpan', [DprdController::class, 'jml_keputusan_inisiatif_simpan'])->name('dprd.jml_keputusan_inisiatif_simpan');
        Route::get('dprd/jml-keputusan-inisiatif/edit/{id}', [DprdController::class, 'jml_keputusan_inisiatif_edit'])->name('dprd.jml_keputusan_inisiatif_edit');
        Route::put('dprd/jml-keputusan-inisiatif/update/{id}', [DprdController::class, 'jml_keputusan_inisiatif_update'])->name('dprd.jml_keputusan_inisiatif_update');
        Route::delete('dprd/jml-keputusan-inisiatif/hapus/{id}', [DprdController::class, 'jml_keputusan_inisiatif_hapus'])->name('dprd.jml_keputusan_inisiatif_hapus');


        // Jumlah Kegiatan DPRD Menurut Jenisnya
        Route::get('dprd/jml-kegiatan/', [DprdController::class, 'jml_kegiatan'])->name('dprd.jml_kegiatan');
        Route::get('dprd/jml-kegiatan/tambah', [DprdController::class, 'jml_kegiatan_tambah'])->name('dprd.jml_kegiatan_tambah');
        Route::post('dprd/jml-kegiatan/simpan', [DprdController::class, 'jml_kegiatan_simpan'])->name('dprd.jml_kegiatan_simpan');
        Route::get('dprd/jml-kegiatan/edit/{id}', [DprdController::class, 'jml_kegiatan_edit'])->name('dprd.jml_kegiatan_edit');
        Route::put('dprd/jml-kegiatan/update/{id}', [DprdController::class, 'jml_kegiatan_update'])->name('dprd.jml_kegiatan_update');
        Route::delete('dprd/jml-kegiatan/hapus/{id}', [DprdController::class, 'jml_kegiatan_hapus'])->name('dprd.jml_kegiatan_hapus');



        // Jumlah Keputusan yang Dihasilkan Oleh DPRD Menurut Jenisnya
        Route::get('dprd/jml-keputusan/', [DprdController::class, 'jml_keputusan'])->name('dprd.jml_keputusan');
        Route::get('dprd/jml-keputusan/tambah', [DprdController::class, 'jml_keputusan_tambah'])->name('dprd.jml_keputusan_tambah');
        Route::post('dprd/jml-keputusan/simpan', [DprdController::class, 'jml_keputusan_simpan'])->name('dprd.jml_keputusan_simpan');
        Route::get('dprd/jml-keputusan/edit/{id}', [DprdController::class, 'jml_keputusan_edit'])->name('dprd.jml_keputusan_edit');
        Route::put('dprd/jml-keputusan/update/{id}', [DprdController::class, 'jml_keputusan_update'])->name('dprd.jml_keputusan_update');
        Route::delete('dprd/jml-keputusan/hapus/{id}', [DprdController::class, 'jml_keputusan_hapus'])->name('dprd.jml_keputusan_hapus');



        // Jumlah Produk Hukum Daerah
        Route::get('dprd/jml-produk-hukum/', [DprdController::class, 'jml_produk_hukum'])->name('dprd.jml_produk_hukum');
        Route::get('dprd/jml-produk-hukum/tambah', [DprdController::class, 'jml_produk_hukum_tambah'])->name('dprd.jml_produk_hukum_tambah');
        Route::post('dprd/jml-produk-hukum/simpan', [DprdController::class, 'jml_produk_hukum_simpan'])->name('dprd.jml_produk_hukum_simpan');
        Route::get('dprd/jml-produk-hukum/edit/{id}', [DprdController::class, 'jml_produk_hukum_edit'])->name('dprd.jml_produk_hukum_edit');
        Route::put('dprd/jml-produk-hukum/update/{id}', [DprdController::class, 'jml_produk_hukum_update'])->name('dprd.jml_produk_hukum_update');
        Route::delete('dprd/jml-produk-hukum/hapus/{id}', [DprdController::class, 'jml_produk_hukum_hapus'])->name('dprd.jml_produk_hukum_hapus');





        // COBA KELOLA MENU DINAMIS //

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
