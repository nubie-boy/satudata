<?php

namespace App\Http\Controllers;

use App\Http\Requests\AkunRequest;
use App\Models\Skpd;
use App\Models\Statistik;
use App\Models\User;
use App\Models\WalidataPendukung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SkpdController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Skpd::orderBy('nama_skpd')->get();
        return view('admin.skpd.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $cekduplikat = Skpd::where('nama_skpd', $request->nama_skpd)->first();
        if ($cekduplikat) {
            toastr()->error('Nama skpd sudah ada');
            return back();
        }

        $data            = new Skpd;
        $data->nama_skpd = $request->nama_skpd;
        $data->save();

        toastr()->success('Data berhasil disimpan');
        return redirect()->route('admin.skpd.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $get = Skpd::where('uuid', $request->get('id'))->first();

        return response()->json($get);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $cekduplikat = Skpd::where('uuid', '!=', $id)->get();
        foreach ($cekduplikat as $cek) {
            if ($cek->nama_skpd == $request->nama_skpd) {
                toastr()->error('Nama skpd sudah ada');
                return back();
            }
        }

        $data            = Skpd::where('uuid', $id)->first();
        $data->nama_skpd = $request->nama_skpd;
        $data->update();

        toastr()->success('Data berhasil diubah');
        return redirect()->route('admin.skpd.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data          = Skpd::where('uuid', $id)->first();
        $user          = User::whereId($data->user_id)->first();
        $walidata      = WalidataPendukung::where('skpd_id', $data->id)->first();
        $user_walidata = User::whereId($walidata->user_id)->first();

        if ($data->delete()) {
            $user->delete();
            $walidata->delete();
            $user_walidata->delete();
        }

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.skpd.index');
    }

    public function tambah_akun(AkunRequest $request)
    {
        $cekduplikat = User::where('username', $request->username)->first();
        if ($cekduplikat) {
            toastr()->error('Username sudah ada');
            return back();
        }

        $user           = new User;
        $user->username = $request->username;
        $user->password = Hash::make('banjarmasin');
        $user->role_id  = 2;
        $user->save();

        if ($user->save() === true) {
            $skpd          = Skpd::whereId($request->skpd_id)->first();
            $skpd->user_id = $user->id;
            $skpd->update();
        }

        toastr()->success('Data berhasil disimpan');
        return redirect()->route('admin.skpd.index');
    }

    public function edit_akun(Request $request)
    {
        $get = User::whereId($request->get('id'))->first();

        return response()->json($get);
    }

    public function update_akun(AkunRequest $request)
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

    public function hapus_akun($id)
    {
        $data = User::whereId($id)->first();
        $skpd = Skpd::where('user_id', $id)->first();

        $skpd->user_id = NULL;

        if ($skpd->update()) {
            $data->delete();
        }

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.skpd.index');
    }

    public function reset_password_akun($id)
    {
        $data = User::findOrFail($id);
        $data->password = Hash::make('banjarmasin');
        $data->update();

        toastr()->success("Reset Password berhasil");
        return redirect()->route('admin.skpd.index');
    }
}
