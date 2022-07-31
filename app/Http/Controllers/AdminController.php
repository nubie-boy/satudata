<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{JenisData, Skpd, User};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function index()
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y'))->count();
        $jenis_data                     = JenisData::get();
        $skpd                           = Skpd::count();
        return view('admin.index', compact('count_data_statistik', 'jenis_data', 'count_data_statistik_tahun_ini', 'skpd'));
    }

    public function profil()
    {
        $data = User::where('id', Auth::user()->id)->first();
        return view('admin.profil.index', compact('data'));
    }

    public function edit_username(Request $request, $id)
    {
        $data = User::where('uuid', $id)->first();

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


        $user = User::where('uuid', $id)->first();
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
