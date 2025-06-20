<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{JenisData, Skpd, User, Verifikasi, DataAttribute, DefinisiOperasional};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends Controller
{
    public function index()
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y'))->count();
        $jenis_data                     = JenisData::orderBy('tahun', 'DESC')->orderBy('updated_at', 'DESC')->get()->take(10);
        $skpd                           = Skpd::count();
        
        // $jsonData = json_encode($jenis_data, JSON_PRETTY_PRINT);

        // $headers = [
        //     'Content-Type' => 'application/json',
        //     'Content-Disposition' => 'attachment; filename="database_export.json"',
        // ];

        // return response($jsonData, Response::HTTP_OK, $headers);

        return view('admin.index', compact('count_data_statistik', 'jenis_data', 'count_data_statistik_tahun_ini', 'skpd'));
    }

    public function insertVerif()
    {
        $jenis_data = JenisData::orderBy('id', 'DESC')->get();
        foreach ($jenis_data as $item) {

            $verif = new Verifikasi;
            $verif->jenis_data_id     = $item->id;
            $verif->verifikator       = 'walidata pendukung';
            $verif->status_verifikasi = 'Sudah Verifikasi';
            $verif->keterangan        = '';
            $verif->save();

            $verif1 = new Verifikasi;
            $verif1->jenis_data_id     = $item->id;
            $verif1->verifikator       = 'walidata';
            $verif1->status_verifikasi = 'Sudah Verifikasi';
            $verif1->keterangan        = '';
            $verif1->save();

            $verif2 = new Verifikasi;
            $verif2->jenis_data_id     = $item->id;
            $verif2->verifikator       = 'bps';
            $verif2->status_verifikasi = 'Sudah Verifikasi';
            $verif2->keterangan        = '';
            $verif2->save();
        }

        toastr()->info("Berhasil");
        return back();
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

    public function reset_all_password()
    {
        $get = User::where('role_id', '!=', 1)->get();
        $data = $get->map(function ($item) {
            $item->password = Hash::make('banjarmasin');
            $item->update();

            return true;
        });

        toastr()->success("Password di reset = banjarmasin");
        return back();
    }

    public function copyDefOp()
    {
        $attr = DataAttribute::get()->map(function ($item) {
            $cek = DefinisiOperasional::where('jenis_data_id', $item->jenis_data_id)->where('variabel', $item->nama_attribute)->first();
            if (empty($cek)) {
                $defop                = new DefinisiOperasional;
                $defop->jenis_data_id = $item->jenis_data_id;
                $defop->variabel      = $item->nama_attribute;
                $defop->save();
            }
        });

        toastr()->success("Copy DefOp Berhasil");
        return back();
    }
}
