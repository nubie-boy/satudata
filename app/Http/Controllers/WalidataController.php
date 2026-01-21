<?php

namespace App\Http\Controllers;

use App\Models\JenisData;
use Illuminate\Http\Request;
use App\Http\Controllers\NotifikasiController;
use App\Models\FormVerifikasi;
use App\Models\Notifikasi;
use App\Models\User;
use App\Models\Verifikasi;
use Carbon\Carbon;

class WalidataController extends Controller
{
    public function index()
    {
        $get_jenis_data = JenisData::orderBy('tahun', 'DESC')
                        ->orderBy('updated_at', 'DESC')
                        ->paginate(10);

        $count_all_data = JenisData::count();
        
        $get_jenis_data = $get_jenis_data->appends(request()->except('page'));

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('admin.walidata.index', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
    }

    public function index_cari(Request $request)
    {
        $keyword = $request->query('k');

        $get_jenis_data = JenisData::where(function($query) use ($keyword) {
        $query->where('jenis_data', 'like', "%$keyword%");
        })
        ->orWhereHas('skpd', function($query) use ($keyword) {
            $query->where('nama_skpd', 'like', "%$keyword%");
        })
        ->orderBy('tahun', 'DESC')
        ->orderBy('id', 'DESC')
        ->get();

        $count_all_data = JenisData::count();

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();

        // dd($jenis_data);
                    
        return view('admin.walidata.index', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
    }

    public function index_perlu_verifikasi()
    {
        $get_jenis_data = JenisData::where('status_verifikasi', 'walidata')->where('status_publish', 0)
                        ->orderBy('tahun', 'DESC')
                        ->orderBy('updated_at', 'DESC')
                        ->paginate(10);

        $count_all_data = JenisData::count();
        
        $get_jenis_data = $get_jenis_data->appends(request()->except('page'));

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('admin.walidata.index-perlu-verifikasi', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
    }

    public function index_cari_perlu_verifikasi(Request $request)
    {
        $keyword = $request->query('k');

        $get_jenis_data = JenisData::where('status_verifikasi', 'walidata')->where('status_publish', 0)
            ->where(function ($query) use ($keyword) {
                $query->where('jenis_data', 'like', "%$keyword%")
                    ->orWhereHas('skpd', function ($q) use ($keyword) {
                        $q->where('nama_skpd', 'like', "%$keyword%");
                    });
            })
            ->orderBy('tahun', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        $count_all_data = JenisData::count();

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();

        // dd($jenis_data);
                    
        return view('admin.walidata.index-perlu-verifikasi', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
    }

    public function index_publish()
    {
        $get_jenis_data = JenisData::where('status_publish', 1)
                        ->orderBy('tahun', 'DESC')
                        ->orderBy('updated_at', 'DESC')
                        ->paginate(10);

        $count_all_data = JenisData::count();
        
        $get_jenis_data = $get_jenis_data->appends(request()->except('page'));

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('admin.walidata.index-publish', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
    }

    public function index_publish_cari(Request $request)
    {
        $keyword = $request->query('k');

        $get_jenis_data = JenisData::where('status_publish', 1)
            ->where(function ($query) use ($keyword) {
                $query->where('jenis_data', 'like', "%$keyword%")
                    ->orWhereHas('skpd', function ($q) use ($keyword) {
                        $q->where('nama_skpd', 'like', "%$keyword%");
                    });
            })
            ->orderBy('tahun', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        $count_all_data = JenisData::count();

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('admin.walidata.index-publish', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
    }

    public function index_belum_publish()
    {
        $get_jenis_data = JenisData::where('status_publish', 0)
                        ->orderBy('tahun', 'DESC')
                        ->orderBy('updated_at', 'DESC')
                        ->paginate(10);

        $count_all_data = JenisData::count();
        
        $get_jenis_data = $get_jenis_data->appends(request()->except('page'));

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('admin.walidata.index-belum-publish', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
    }

    public function index_belum_publish_cari(Request $request)
    {
        $keyword = $request->query('k');

        $get_jenis_data = JenisData::where('status_publish', 0)
            ->where(function ($query) use ($keyword) {
                $query->where('jenis_data', 'like', "%$keyword%")
                    ->orWhereHas('skpd', function ($q) use ($keyword) {
                        $q->where('nama_skpd', 'like', "%$keyword%");
                    });
            })
            ->orderBy('tahun', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        $count_all_data = JenisData::count();

        $jenis_data = $get_jenis_data->map(function ($item) {
            $cek_verif = Verifikasi::where('jenis_data_id', $item->id)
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

        $formVerifikasi = FormVerifikasi::get();
                    
        return view('admin.walidata.index-belum-publish', compact('jenis_data', 'formVerifikasi', 'get_jenis_data', 'count_all_data'));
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
            $notifikasi->notif([$data->uuid, $data->jenis_data, 'Walidata', $user_penerima1, $keterangan_notif]);

            // ke Walidata Pendukung
            $notifikasi->notif([$data->uuid, $data->jenis_data, 'Walidata', $user_penerima2, $keterangan_notif]);
            
            // ke SKPD
            $notifikasi->notif([$data->uuid, $data->jenis_data, 'Walidata', $data->skpd->user_id, $keterangan_notif]);
        }

        toastr()->success('Data berhasil di publish');
        return redirect()->back();
    }

    public function batalPublish(Request $request)
    {
        $id = $request->id;

        $data = JenisData::where('id', $id)->first();
        $data->status_publish = 0;

        if ($data->update()) {
            $notif = Notifikasi::where('uuid_jenis_data', $data->uuid)->where('dari', 'Walidata')->where('keterangan', 'Data telah di Publish')->get();
            if ($notif->count() > 0) {
                foreach ($notif as $item) {
                    $item->delete();
                }
            }
        }

        toastr()->success('Data batal di publish');
        return redirect()->back();
    }
}
