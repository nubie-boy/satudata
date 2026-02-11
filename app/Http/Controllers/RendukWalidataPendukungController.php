<?php

namespace App\Http\Controllers;

use App\Models\{FormVerifikasiRenduk, Notifikasi, Renduk, RendukDetail, User, VerifikasiRenduk, WalidataPendukung};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RendukWalidataPendukungController extends Controller
{
    public function index()
    {
        $skpd   = WalidataPendukung::where('user_id', Auth::user()->id)->first();
        $renduk = Renduk::where('skpd_id', $skpd->skpd->id)->first();
        $data   = RendukDetail::where('renduk_id', $renduk->id)->get();


        $formVerifikasi = FormVerifikasiRenduk::where('renduk_id', $renduk->id)->get();

        // UPDATE STATUS BACA NOTIF
        $notifikasi = new NotifikasiController;
        $notifikasi->update_status_baca($renduk->uuid, Auth::user()->id);

        return view('walidata-pendukung.renduk.index', compact('data', 'renduk', 'formVerifikasi'));
    }

    public function verifikasi(Request $request)
    {
        $id                 = $request->renduk_id;
        $status_verifikasi  = $request->status_verifikasi;
        $pertanyaan         = 'Apakah data sudah terisi lengkap dan sesuai dengan satuannya?';
        $jawaban            = $request->jawaban;

        if ($status_verifikasi == "Sudah Verifikasi") {
            $data_status_verifikasi = "walidata";
            $keterangan             = "";

        } else
        if ($status_verifikasi == "Perlu Perbaikan") {
            $data_status_verifikasi = "produsen data";
            $keterangan             = $request->keterangan;
        }
        
        $data                    = Renduk::where('id', $id)->first();
        $data->status_verifikasi = $data_status_verifikasi;

        if ($data->update()) {
            // SIMPAN KE RIWAYAT VERIFIKASI
            $verifikasi                    = new VerifikasiRenduk;
            $verifikasi->renduk_id         = $id;
            $verifikasi->verifikator       = "walidata pendukung";
            $verifikasi->status_verifikasi = $status_verifikasi;
            $verifikasi->keterangan        = $keterangan;
            $verifikasi->save();

            // NOTIFIKASI
            $notifikasi = new NotifikasiController;

            // PENERIMA NOTIF
            if ($data_status_verifikasi == "produsen data") {
                $user_penerima    = $data->skpd->user_id;
                $keterangan_notif = $status_verifikasi.' : '.$keterangan;

                // ke SKPD jika Perlu Perbaikan
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata Pendukung ', $user_penerima, $keterangan_notif]);
            } else {
                $user = User::where('role_id', 1)->first();
                $user_penerima    = $user->id;
                $keterangan_notif = $status_verifikasi;

                // ke Walidata
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata Pendukung', $user_penerima, $keterangan_notif]);
                
                // ke SKPD
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata Pendukung', $data->skpd->user_id, $keterangan_notif]);
            }

            // FORM VERIFIKASI
            $form_verifikasi = new FormVerifikasiController;
            $form_verifikasi->simpanRenduk([$data->id, 'Walidata Pendukung', $pertanyaan, $jawaban]);

        }

        toastr()->success('Verifikasi Data Berhasil');
        return redirect()->back();
    }

    public function batal_verifikasi(Request $request)
    {
        $id           = $request->id;
        $uuid_renduk  = $request->uuid_renduk;

        $data = Renduk::whereId($id)->first();
        $data->status_verifikasi = 'walidata pendukung';
        
        if ($data->update()) {
            $verifikasi = VerifikasiRenduk::where('renduk_id', $id)->where('verifikator', 'walidata pendukung')->latest()->first();
            if ($verifikasi) {
                $verifikasi->delete();
            }
            
            $form_verifikasi = FormVerifikasiRenduk::where('renduk_id', $id)->where('verifikator', 'Walidata Pendukung')->latest()->first();
            if ($form_verifikasi) {
                $form_verifikasi->delete();
            }

            $notif = Notifikasi::where('uuid_jenis_data', $uuid_renduk)->where('dari', 'Walidata Pendukung')->get();
            if ($notif->count() > 0) {
                foreach ($notif as $item) {
                    $item->delete();
                }
            }

            toastr()->success('Verifikasi Data Berhasil Dibatalkan');
            return redirect()->back();
        }
    }
}
