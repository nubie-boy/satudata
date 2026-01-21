<?php

namespace App\Http\Controllers;

use App\Models\FormVerifikasi;
use App\Models\JenisData;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BpsController extends Controller
{
    public function index()
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_publish   = JenisData::where('status_publish', 1)->count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y') - 1)->count();
        $get_jenis_data                 = JenisData::orderBy('tahun', 'DESC')
                                            ->orderBy('updated_at', 'DESC')
                                            ->paginate(10);
        
        $get_jenis_data = $get_jenis_data->appends(request()->except('page'));
        
        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
                            ->orderBy('id', 'DESC')
                            ->first(); 

            if (empty($cek_verif)) {
                $item->sts_warna = "#faee6b"; // KUNING
                
            }elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && $cek_verif->verifikator == "bps" && $item->status_publish == 0) {
                $item->sts_warna = "#abf2a2"; // HIJAU

            } elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && ($cek_verif->verifikator == "walidata" || $cek_verif->verifikator == "walidata pendukung")) {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi != "produsen data") {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi == "produsen data") {
                $item->sts_warna = "#f7b0b0"; // MERAH
            }

            return $item;
        });

        $formVerifikasi = FormVerifikasi::get();

        return view('bps.index', compact('count_data_statistik', 'count_data_statistik_publish', 'jenis_data', 'count_data_statistik_tahun_ini', 'formVerifikasi', 'get_jenis_data'));
    }

    public function index_cari(Request $request)
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_publish   = JenisData::where('status_publish', 1)->count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y') - 1)->count();

        $keyword = $request->query('k');

        $get_jenis_data = JenisData::where(function($query) use ($keyword) {
        $query->where('jenis_data', 'like', "%$keyword%");
        })
        ->orWhereHas('skpd', function($query) use ($keyword) {
            $query->where('nama_skpd', 'like', "%$keyword%");
        })
        ->orderBy('tahun', 'DESC')
        ->orderBy('id', 'DESC')
        ->get();

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
                            ->orderBy('id', 'DESC')
                            ->first(); 

            if (empty($cek_verif)) {
                $item->sts_warna = "#faee6b"; // KUNING
                
            }elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && $cek_verif->verifikator == "bps" && $item->status_publish == 0) {
                $item->sts_warna = "#abf2a2"; // HIJAU

            } elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && ($cek_verif->verifikator == "walidata" || $cek_verif->verifikator == "walidata pendukung")) {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi != "produsen data") {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi == "produsen data") {
                $item->sts_warna = "#f7b0b0"; // MERAH
            }

            return $item;
        });

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('bps.index', compact('count_data_statistik', 'count_data_statistik_publish', 'jenis_data', 'count_data_statistik_tahun_ini', 'formVerifikasi', 'get_jenis_data'));
    }

    public function index_perlu_verifikasi()
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_publish   = JenisData::where('status_publish', 1)->count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y') - 1)->count();
        $get_jenis_data                 = JenisData::where('status_verifikasi', 'bps')
                                            ->orderBy('tahun', 'DESC')
                                            ->orderBy('updated_at', 'DESC')
                                            ->paginate(10);
        
        $get_jenis_data = $get_jenis_data->appends(request()->except('page'));
        
        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
                            ->orderBy('id', 'DESC')
                            ->first(); 

            if (empty($cek_verif)) {
                $item->sts_warna = "#faee6b"; // KUNING
                
            }elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && $cek_verif->verifikator == "bps" && $item->status_publish == 0) {
                $item->sts_warna = "#abf2a2"; // HIJAU

            } elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && ($cek_verif->verifikator == "walidata" || $cek_verif->verifikator == "walidata pendukung")) {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi != "produsen data") {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi == "produsen data") {
                $item->sts_warna = "#f7b0b0"; // MERAH
            }

            return $item;
        });

        $formVerifikasi = FormVerifikasi::get();

        return view('bps.index-perlu-verifikasi', compact('count_data_statistik', 'count_data_statistik_publish', 'jenis_data', 'count_data_statistik_tahun_ini', 'formVerifikasi', 'get_jenis_data'));
    }

    public function index_cari_perlu_verifikasi(Request $request)
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_publish   = JenisData::where('status_publish', 1)->count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y') - 1)->count();

        $keyword = $request->query('k');

        $get_jenis_data = JenisData::where('status_verifikasi', 'bps')
            ->where(function ($query) use ($keyword) {
                $query->where('jenis_data', 'like', "%$keyword%")
                    ->orWhereHas('skpd', function ($q) use ($keyword) {
                        $q->where('nama_skpd', 'like', "%$keyword%");
                    });
            })
            ->orderBy('tahun', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
                            ->orderBy('id', 'DESC')
                            ->first(); 

            if (empty($cek_verif)) {
                $item->sts_warna = "#faee6b"; // KUNING
                
            }elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && $cek_verif->verifikator == "bps" && $item->status_publish == 0) {
                $item->sts_warna = "#abf2a2"; // HIJAU

            } elseif ($cek_verif->status_verifikasi == "Sudah Verifikasi" && ($cek_verif->verifikator == "walidata" || $cek_verif->verifikator == "walidata pendukung")) {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi != "produsen data") {
                $item->sts_warna = "#faee6b"; // KUNING

            } elseif ($cek_verif->status_verifikasi == "Perlu Perbaikan" && $item->status_verifikasi == "produsen data") {
                $item->sts_warna = "#f7b0b0"; // MERAH
            }

            return $item;
        });

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('bps.index-perlu-verifikasi', compact('count_data_statistik', 'count_data_statistik_publish', 'jenis_data', 'count_data_statistik_tahun_ini', 'formVerifikasi', 'get_jenis_data'));
    }

    public function profil()
    {
        $data           = User::where('id', Auth::user()->id)->first();
        $all_jenis_data = JenisData::count();
        return view('bps.profil.index2', compact('data', 'all_jenis_data'));
    }

    public function edit_username(Request $request, $id)
    {
        $data = User::where('id', $id)->first();

        if ($request->username) {
            $messages = [
                'unique'     => 'Username sudah digunakan',
                'alpha_dash' => 'Username tidak boleh menggunakan karakter spasi',
                'required'   => ':attribute tidak boleh kosong',
            ];

            $validasi = Validator::make($request->all(), [
                'username'  => 'required|alpha_dash|unique:user,username,' . $id,
                'password'  => 'required'
            ], $messages);

            if ($validasi->fails()) {
                return back()
                    ->withErrors($validasi)
                    ->withInput();
            }
        }

        if (Hash::check($request->password, $data->password)) {
            $data->username = $request->username;
            $data->update();

            toastr()->success('Username Diubah');
            return back();
        } else {
            toastr()->info("Konfirmasi password salah!");
            return back();
        }
    }

    public function edit_password(Request $request, $id)
    {
        $messages = [
            'required'                 =>  ':attribute tidak boleh kosong',
            'min'                      =>  ':attribute minimal 3 karakter'
        ];

        $validasi = Validator::make($request->all(), [
            'password_lama'            => 'required',
            'password_baru'            => 'required|min:3',
            'konfirmasi_password_baru' => 'required|min:3'
        ], $messages);

        if ($validasi->fails()) {
            return back()
                ->withErrors($validasi);
        }


        $user = User::findOrFail($id);
        $cek  = Hash::check($request->password_lama, $user->password);
        if ($cek) {
            if ($request->password_baru == $request->konfirmasi_password_baru) {
                $user->password = Hash::make($request->password_baru);
                $user->update();
                toastr()->success("Password Diubah");
                return back();
            } else {
                toastr()->error("Password baru dan konfirmasi password tidak sama!");
                return back();
            }
        } else {
            toastr()->error("Password lama salah!");
            return back();
        }
    }
}
