<?php

namespace App\Http\Controllers;

use App\Models\JenisData;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index_admin()
    {
        $query = Notifikasi::where('user_id', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->get();

        $data = $query->map(function ($item) {
            $jenis_data = JenisData::where('uuid', $item->uuid_jenis_data)->first();

            if ($jenis_data) {
                $item->judul_data = $jenis_data->jenis_data;
                $item->nama_skpd = $jenis_data->skpd->nama_skpd;
            } else {
                $item->judul_data = "";
                $item->nama_skpd = "";
            }

            return $item;
        });

        return view('admin.notifikasi', compact('data'));
    }

    public function index_user()
    {
        $query = Notifikasi::where('user_id', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->get();

        $data = $query->map(function ($item) {
            $jenis_data = JenisData::where('uuid', $item->uuid_jenis_data)->first();

            if ($jenis_data) {
                $item->judul_data = $jenis_data->jenis_data;
            } else {
                $item->judul_data = "";
            }

            return $item;
        });

        return view('user.notifikasi', compact('data'));
    }


    public function index_wp()
    {
        $query = Notifikasi::where('user_id', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->get();

        $data = $query->map(function ($item) {
            $jenis_data = JenisData::where('uuid', $item->uuid_jenis_data)->first();

            if ($jenis_data) {
                $item->judul_data = $jenis_data->jenis_data;
            } else {
                $item->judul_data = "";
            }

            return $item;
        });

        return view('walidata-pendukung.notifikasi', compact('data'));
    }

    public function index_bps()
    {
        $query = Notifikasi::where('user_id', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->get();

        $data = $query->map(function ($item) {
            $jenis_data = JenisData::where('uuid', $item->uuid_jenis_data)->first();
            
            if ($jenis_data) {
                $item->judul_data = $jenis_data->jenis_data;
                $item->nama_skpd = $jenis_data->skpd->nama_skpd;
            } else {
                $item->judul_data = "";
                $item->nama_skpd = "";
            }

            return $item;
        });

        return view('bps.notifikasi', compact('data'));
    }

    public function hapus($id)
    {
        $data = Notifikasi::where('id', $id)->delete();

        if ($data) {
            toastr()->success('Data berhasil di hapus');
        } else {
            toastr()->error('Data gagal di hapus');
        }

        return redirect()->back();
    }

    public function notif($value = [])
    {
        $data = new Notifikasi;
        $data->uuid_jenis_data = $value[0];
        $data->jenis_data      = $value[1];
        $data->dari            = $value[2];
        $data->user_id         = $value[3];
        $data->keterangan      = $value[4];

        if ($data->save()) {
            return true;
        } else {
            return false;
        }
    }

    public function update_status_baca($id, $user_id)
    {
        $data = Notifikasi::where('uuid_jenis_data', $id)->where('user_id', $user_id)->get();
        foreach ($data as $item) {
            if ($item->status_baca == 0) {
                $item->status_baca = 1;
                $item->update();
            }
        }
        return true;
    }
}
