<?php

namespace App\Http\Controllers;

use App\Models\{FormVerifikasiRenduk, Notifikasi, Renduk, RendukDetail, User, VerifikasiRenduk, WalidataPendukung};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RendukBpsController extends Controller
{
    public function index()
    {
        $get_data = Renduk::orderBy('updated_at', 'DESC')->paginate(10);
        $get_data = $get_data->appends(request()->except('page'));

        $data = $get_data->map(function ($item) {
            $cek_verif = VerifikasiRenduk::where('renduk_id', $item->id)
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

        $formVerifikasi = FormVerifikasiRenduk::get();

        return view('bps.renduk.index', compact('data', 'formVerifikasi', 'get_data'));
    }

    public function index_cari(Request $request)
    {
        $keyword = $request->query('k');

        $get_data = Renduk::WhereHas('skpd', function($query) use ($keyword) {
            $query->where('nama_skpd', 'like', "%$keyword%");
        })
        ->get();

        $data = $get_data->map(function ($item) {
            $cek_verif = VerifikasiRenduk::where('renduk_id', $item->id)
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

        $formVerifikasi = FormVerifikasiRenduk::get();
                    
        return view('bps.renduk.index', compact('data', 'formVerifikasi', 'get_data'));
    }

    public function detail($id)
    {
        $renduk = Renduk::where('uuid',$id)->first();
        $data   = RendukDetail::where('renduk_id', $renduk->id)->get();

        $formVerifikasi = FormVerifikasiRenduk::where('renduk_id', $renduk->id)->get();

        // UPDATE STATUS BACA NOTIF
        $notifikasi = new NotifikasiController;
        $notifikasi->update_status_baca($renduk->uuid, Auth::user()->id);

        return view('bps.renduk.detail', compact('renduk', 'data', 'formVerifikasi'));
    }

    public function verifikasi(Request $request)
    {
        // dd($request->all());
        $id                 = $request->renduk_id;
        $status_verifikasi  = $request->status_verifikasi;
        $pertanyaan         = 'Apakah data sudah terisi lengkap dan sesuai dengan satuannya?';
        $jawaban            = $request->jawaban;

        if ($status_verifikasi == "Sudah Verifikasi") {
            $data_status_verifikasi = "Walidata";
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
            $verifikasi->verifikator       = "bps";
            $verifikasi->status_verifikasi = $status_verifikasi;
            $verifikasi->keterangan        = $keterangan;
            $verifikasi->save();

            // NOTIFIKASI
            $notifikasi = new NotifikasiController;

            // PENERIMA NOTIF
            $user             = User::where('role_id', 1)->first(); // WALIDATA
            $user_penerima1   = $user->id;
            
            $user_penerima2   = $data->skpd->walidata_pendukung->user_id; // WALIDATA PENDUKUNG

            if ($data_status_verifikasi == "produsen data") {
                $user_penerima    = $data->skpd->user_id;
                $keterangan_notif = $status_verifikasi.' : '.$keterangan;

                // ke SKPD jika Perlu Perbaikan
                $notifikasi->notif([$data->uuid, 'Renduk', 'BPS', $user_penerima, $keterangan_notif]);

                // ke Walidata Pendukung jika Perlu Perbaikan
                $notifikasi->notif([$data->uuid, 'Renduk', 'BPS', $user_penerima2, $keterangan_notif]);

                // ke Walidata jika Perlu Perbaikan
                $notifikasi->notif([$data->uuid, 'Renduk', 'BPS', $user_penerima1, $keterangan_notif]);
            } else {
                $keterangan_notif = $status_verifikasi;

                // ke Walidata
                $notifikasi->notif([$data->uuid, 'Renduk', 'BPS', $user_penerima1, $keterangan_notif]);

                // ke Walidata Pendukung
                $notifikasi->notif([$data->uuid, 'Renduk', 'BPS', $user_penerima2, $keterangan_notif]);
                
                // ke SKPD
                $notifikasi->notif([$data->uuid, 'Renduk', 'BPS', $data->skpd->user_id, $keterangan_notif]);
            }

            // FORM VERIFIKASI
            $form_verifikasi = new FormVerifikasiController;
            $form_verifikasi->simpanRenduk([$data->id, 'BPS', $pertanyaan, $jawaban]);

        }

        toastr()->success('Verifikasi Data Berhasil');
        return redirect()->back();
    }

    public function batal_verifikasi(Request $request)
    {
        $id           = $request->id;
        $uuid_renduk  = $request->uuid_renduk;

        $data = Renduk::whereId($id)->first();
        $data->status_verifikasi = 'BPS';
        
        if ($data->update()) {
            $verifikasi = VerifikasiRenduk::where('renduk_id', $id)->where('verifikator', 'BPS')->latest()->first();
            if ($verifikasi) {
                $verifikasi->delete();
            }
            
            $form_verifikasi = FormVerifikasiRenduk::where('renduk_id', $id)->where('verifikator', 'BPS')->latest()->first();
            if ($form_verifikasi) {
                $form_verifikasi->delete();
            }

            $notif = Notifikasi::where('uuid_jenis_data', $uuid_renduk)->where('dari', 'BPS')->get();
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
