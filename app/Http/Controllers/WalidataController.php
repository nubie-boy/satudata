<?php

namespace App\Http\Controllers;

use App\Models\JenisData;
use Illuminate\Http\Request;
use App\Http\Controllers\NotifikasiController;
use App\Models\User;

class WalidataController extends Controller
{
    public function index()
    {
    $jenis_data = JenisData::where('status_verifikasi', 'walidata')
                    ->orwhereHas('verifikasi', function ($query) {
                        $query->where('verifikator', 'walidata');
                    })
                    ->orderBy('tahun', 'DESC')->get();
                    
        return view('admin.walidata.index', compact('jenis_data'));
    }

    public function publish(Request $request)
    {
        $id = $request->id;

        $data = JenisData::where('id', $id)->first();
        $data->status_publish = 1;

        if ($data->update()) {
            // NOTIFIKASI
            $notifikasi = new NotifikasiController;

            $user_bps         = User::where('role_id', 4)->first();
            $user_penerima1   = $user_bps->id;
            
            $user_penerima2   = $data->skpd->walidata_pendukung->user_id;
            $keterangan_notif = "Data telah di Publish";

            // ke BPS
            $notifikasi->notif([$data->uuid, 'Walidata', $user_penerima1, $keterangan_notif]);

            // ke Walidata Pendukung
            $notifikasi->notif([$data->uuid, 'Walidata', $user_penerima2, $keterangan_notif]);
            
            // ke SKPD
            $notifikasi->notif([$data->uuid, 'Walidata', $data->skpd->user_id, $keterangan_notif]);
        }

        toastr()->success('Data berhasil di publish');
        return redirect()->back();
    }
}
