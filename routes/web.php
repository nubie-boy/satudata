<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    LoginController,
    AdminController,
    SkpdController,
    DprdController,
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


Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login/ceklogin', [LoginController::class, 'ceklogin'])->name('ceklogin');

Route::middleware(['admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('adminIndex');

        // SKPD
        Route::resource('skpd', SkpdController::class);
        Route::post('/skpd/edit', [SkpdController::class, 'edit'])->name('skpd_edit');
        Route::post('/skpd/tambah/akun', [SkpdController::class, 'tambah_akun'])->name('skpd_tambah_akun');
        Route::post('/skpd/edit/akun', [SkpdController::class, 'edit_akun'])->name('skpd_edit_akun');
        Route::put('/skpd/edit/akun/{id}', [SkpdController::class, 'update_akun'])->name('skpd_update_akun');
        Route::delete('/skpd/hapus/akun/{id}', [SkpdController::class, 'hapus_akun'])->name('skpd_hapus_akun');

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
    });
});
