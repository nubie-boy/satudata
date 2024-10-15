<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostWalidataPendukungRequest;
use App\Http\Requests\PutWalidataPendukungRequest;
use App\Models\JenisData;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Verifikasi;
use App\Models\WalidataPendukung;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class WalidataPendukungController extends Controller
{
    public function index()
    {
        $skpd                           = WalidataPendukung::where('user_id', Auth::user()->id)->first();
        $count_data_statistik           = JenisData::where('skpd_id', $skpd->skpd_id)->count();
        $count_data_statistik_publish   = JenisData::where('skpd_id', $skpd->skpd_id)->where('status_publish', 1)->count();
        $count_data_statistik_tahun_ini = JenisData::where('skpd_id', $skpd->skpd_id)->where('tahun', date('Y') - 1)->count();
        $jenis_data                     = JenisData::where('skpd_id', $skpd->skpd_id)
                                            ->whereNotIn('status_verifikasi', ['produsen data'])
                                            // ->whereHas('verifikasi', function ($query) {
                                            //     $query->where('verifikator', 'walidata pendukung');
                                            // })
                                            // ->orwhere('status_verifikasi', 'walidata')
                                            // ->orwhere('status_verifikasi', 'bps')
                                            ->orderBy('tahun', 'DESC')
                                            ->orderBy('updated_at', 'DESC')
                                            ->get();
        return view('walidata-pendukung.index', compact('count_data_statistik', 'count_data_statistik_publish', 'jenis_data', 'count_data_statistik_tahun_ini'));
    }

    public function profil()
    {
        $data = WalidataPendukung::where('user_id', Auth::user()->id)->first();
        return view('walidata-pendukung.profil.index2', compact('data'));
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

    public function store(PostWalidataPendukungRequest $request)
    {
        $cekduplikat = User::where('username', $request->username)->first();
        if ($cekduplikat) {
            toastr()->error('Username sudah ada');
            return back();
        }

        $user           = new User;
        $user->username = $request->username;
        $user->password = Hash::make('banjarmasin');
        $user->role_id  = 3;
        $user->save();

        if ($user->save()) {
            $data          = new WalidataPendukung;
            $data->user_id = $user->id;
            $data->skpd_id = $request->skpd_id;
            $data->save();
        }

        toastr()->success('Data berhasil disimpan');
        return redirect()->route('admin.skpd.index');
    }

    public function edit(Request $request)
    {
        $get = User::whereId($request->get('id'))->first();

        return response()->json($get);
    }

    public function update(PutWalidataPendukungRequest $request)
    {
        $cekduplikat = User::where('id', '!=', $request->user_id)->get();
        foreach ($cekduplikat as $cek) {
            if ($cek->username == $request->username) {
                toastr()->error('Username sudah ada');
                return back();
            }
        }

        $user           = User::whereId($request->user_id)->first();
        $user->username = $request->username;
        $user->update();

        toastr()->success('Data berhasil diubah');
        return redirect()->route('admin.skpd.index');
    }

    public function destroy($id)
    {
        $user = User::whereId($id)->first();
        $data = WalidataPendukung::where('user_id', $id)->first();


        if ($user->delete()) {
            $data->delete();
        }

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.skpd.index');
    }

    public function reset($id)
    {
        $data = User::findOrFail($id);
        $data->password = Hash::make('banjarmasin');
        $data->update();

        toastr()->success('Password diubah menjadi 123');
        return redirect()->route('admin.skpd.index');
    }
}
