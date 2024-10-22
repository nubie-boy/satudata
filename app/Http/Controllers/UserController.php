<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserEditProfilRequest;
use App\Models\JenisData;
use App\Models\Skpd;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $count_data_statistik           = JenisData::where('skpd_id', Auth::user()->skpd->id)->count();
        $count_data_statistik_publish   = JenisData::where('skpd_id', Auth::user()->skpd->id)->where('status_publish', 1)->count();
        $count_data_statistik_tahun_ini = JenisData::where('skpd_id', Auth::user()->skpd->id)->where('tahun', date('Y') - 1)->count();
        $get_jenis_data                 = JenisData::where('skpd_id', Auth::user()->skpd->id)->orderBy('updated_at', 'DESC')->orderBy('tahun', 'DESC')->get();
        
        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
                            ->orderBy('updated_at', 'DESC')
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

        return view('user.index', compact('count_data_statistik', 'count_data_statistik_publish', 'jenis_data', 'count_data_statistik_tahun_ini'));
    }

    public function profil()
    {
        $data = Skpd::where('user_id', Auth::user()->id)->first();
        return view('user.profil.index2', compact('data'));
    }

    public function edit_profil(UserEditProfilRequest $request, $uuid)
    {
        $data            = Skpd::where('uuid', $uuid)->first();
        $data->nama_skpd = $request->nama_skpd;
        $data->email     = $request->email;
        $data->update();

        toastr()->success("Data profil diubah");
        return back();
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
                toastr()->info("Password baru dan konfirmasi password tidak sama!");
                return back();
            }
        } else {
            toastr()->info("Password lama salah!");
            return back();
        }
    }
}
