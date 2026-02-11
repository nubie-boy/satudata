<?php

namespace App\Http\Controllers;

use App\Models\{FormVerifikasiRenduk, Renduk, RendukDetail, VerifikasiRenduk, WalidataPendukung};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RendukUserController extends Controller
{
    public function index()
    {
        $renduk = Renduk::where('skpd_id', Auth::user()->skpd->id)->first();
        $data   = RendukDetail::where('renduk_id', $renduk->id)->get();

        // FORM VERIFIKASI
        $formVerifikasi = FormVerifikasiRenduk::where('renduk_id', $renduk->id)->get();

        // CEK VERIFIKASI PERLU PERBAIKAI (LATEST)
        $cek_sts_verif = VerifikasiRenduk::where('renduk_id', $renduk->id)->latest()->first();

        // UPDATE STATUS BACA NOTIF
        $notifikasi = new NotifikasiController;
        $notifikasi->update_status_baca($renduk->uuid, Auth::user()->id);


        return view('user.renduk.index', compact('data', 'renduk', 'formVerifikasi', 'cek_sts_verif'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_data_edit.*'        => 'required',
            'produsen_data_edit.*'    => 'required',
            'klasifikasi_data_edit.*' => 'required',
            'satuan_edit.*'           => 'required',
        ]);

        $renduk_id = $request->renduk_id;

        DB::transaction(function () use ($request, $renduk_id) {

            RendukDetail::where('renduk_id', $renduk_id)->delete();

            foreach ($request->nama_data_edit as $i => $nama) {

                RendukDetail::create([
                    'renduk_id'        => $renduk_id,
                    'nama_data'        => $nama,
                    'produsen_data'    => $request->produsen_data_edit[$i],
                    'klasifikasi_data' => $request->klasifikasi_data_edit[$i],
                    'satuan'           => $request->satuan_edit[$i],
                    'nilai_2025'       => $request->nilai_2025_edit[$i],
                ]);
            }
        });

        toastr()->success('Data berhasil diubah');
        return redirect()->back()->with('div_focus', true);
    }

    public function ajukan(Request $request)
    {
        $renduk_id = $request->renduk_id;
        
        $data      = Renduk::where('id', $renduk_id)->first();
        $data->status_pengajuan = 1;
        $data->status_verifikasi = 'walidata pendukung';

        if ($data->update()) {
            // penerima
            $walidata_pendukung = WalidataPendukung::where('skpd_id', $data->skpd_id)->first();

            $notifikasi = new NotifikasiController;
            $notifikasi->notif([$data->uuid, 'Renduk', 'Admin SKPD', $walidata_pendukung->user_id ,'Permohonan pengajuan data renduk']);

            toastr()->success('Data berhasil diajukan');
        } else {
            toastr()->success('Data gagal diajukan');
        }
        
        return redirect()->back();
    }
}
