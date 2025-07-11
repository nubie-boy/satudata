<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{JenisData, Skpd, BidangUrusan, WalidataPendukung};
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotifikasiController;

class JenisDataUserController extends Controller
{
    public function index()
    {
        $data = JenisData::where('skpd_id', Auth::user()->skpd->id)->get();
        return view('user.jenis-data.index', compact('data'));
    }

    public function tambah()
    {
        $bidang_urusan = BidangUrusan::orderBy('bidang_urusan', 'ASC')->get();
        return view('user.jenis-data.tambah', compact('bidang_urusan'));
    }

    public function simpan(Request $request)
    {
        $cekduplikat = JenisData::where('jenis_data', $request->jenis_data)->where('skpd_id', Auth::user()->skpd->id)->where('tahun', $request->tahun)->first();
        if ($cekduplikat) {
            toastr()->error('Jenis data sudah ada');
            return back();
        }

        $data = new JenisData;
        $data->fill($request->all());
        $data->skpd_id = Auth::user()->skpd->id;
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('user.jenis_data');
    }

    public function edit($id)
    {
        $data = JenisData::whereUuid($id)->first();
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();
        $bidang_urusan = BidangUrusan::orderBy('bidang_urusan', 'ASC')->get();
        return view('user.jenis-data.edit', compact('data', 'skpd', 'bidang_urusan'));
    }

    public function update(Request $request, $id)
    {
        $cekduplikat = JenisData::where('id', '!=', $id)->where('jenis_data', $request->jenis_data)->where('skpd_id', Auth::user()->skpd->id)->where('tahun', $request->tahun)->first();
        if ($cekduplikat) {
            toastr()->error('Jenis data sudah ada');
            return back();
        }

        $data             = JenisData::find($id);
        $data->fill($request->all());
        $data->jenis_data = $request->jenis_data;
        $data->tahun      = $request->tahun;
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('user.data_statistik', $data->uuid);
    }

    public function hapus($id)
    {
        $data = JenisData::whereUuid($id)->first();

        if ($data->data_attribute()->exists()) {
            toastr()->error('Jenis data tidak bisa di hapus karena telah digunakan');
            return back();
        } else {
            $data->delete();
        }

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('user.jenis_data');
    }

    public function ajukan(Request $request)
    {
        $data = JenisData::where('uuid', $request->uuid)->first();
        $data->status_verifikasi = "walidata pendukung";

        // penerima
        $walidata_pendukung = WalidataPendukung::where('skpd_id', $data->skpd->id)->first();

        if ($data->update()) {
            $notifikasi = new NotifikasiController;
            $notifikasi->notif([$request->uuid, $data->jenis_data, 'Admin SKPD', $walidata_pendukung->user_id ,'Permohonan pengajuan data statistik']);
        }

        toastr()->success('Data berhasil diajukan');
        return redirect()->route('user.index');
    }

    public function edit_catatan(Request $request)
    {
        $data = JenisData::select('catatan')->where('uuid', $request->input('id'))->first();

        return response()->json($data);
    }

    public function update_catatan(Request $request, $uuid)
    {
        $data = JenisData::where('uuid', $uuid)->first();
        $data->catatan = $request->catatan;
        $data->update();

        toastr()->success('Data berhasil diubah');
        return redirect()->back()->with('def_catatan', true);
    }
}
