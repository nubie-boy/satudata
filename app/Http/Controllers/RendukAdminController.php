<?php

namespace App\Http\Controllers;

use App\Models\{FormVerifikasiRenduk, Notifikasi, Renduk, RendukDetail, Skpd, User, VerifikasiRenduk, WalidataPendukung};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RendukAdminController extends Controller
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

        return view('admin.renduk.index', compact('data', 'formVerifikasi', 'get_data'));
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
                    
        return view('admin.renduk.index', compact('data', 'formVerifikasi', 'get_data'));
    }

    public function tarikDataSkpd()
    {
        $data = Skpd::where('nama_skpd', 'NOT LIKE', '%Kelurahan%')->orderBy('nama_skpd')->get()
            ->map(function ($item) {
                Renduk::create([
                    'skpd_id' => $item->id,
                ]);
            });

        if ($data) {
            toastr()->success('Tarik data SKPD berhasil');
        } else {
            toastr()->error('Tarik data SKPD gagal');
        }

        return redirect()->back();
    }

    public function detail($id)
    {
        $renduk = Renduk::where('uuid',$id)->first();
        $data   = RendukDetail::where('renduk_id', $renduk->id)->get();

        $formVerifikasi = FormVerifikasiRenduk::where('renduk_id', $renduk->id)->get();

        // UPDATE STATUS BACA NOTIF
        $notifikasi = new NotifikasiController;
        $notifikasi->update_status_baca($renduk->uuid, Auth::user()->id);

        return view('admin.renduk.detail', compact('renduk', 'data', 'formVerifikasi'));
    }

    public function simpan(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'nama_data.*'        => 'required',
            'produsen_data.*'    => 'required',
            'klasifikasi_data.*' => 'required',
            'satuan.*'           => 'required',
        ]);

        foreach($request->nama_data as $i => $nama){

        RendukDetail::create([
            'nama_data'        => $nama,
            'renduk_id'        => $request->renduk_id,
            'produsen_data'    => $request->produsen_data[$i],
            'klasifikasi_data' => $request->klasifikasi_data[$i],
            'satuan'           => $request->satuan[$i],
            'nilai_2025'       => $request->nilai_2025[$i],
            ]);
        }

        toastr()->success('Data berhasil disimpan');
        return redirect()->back()->with('foot_focus', true);
    }

    public function update(Request $request)
    {
        // dd($request->all());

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
        return redirect()->back()->with('foot_focus', true);
    }


    public function hapus($id)
    {
        RendukDetail::findOrFail($id)->delete();

        return response()->json(['success' => true]);
    }


    public function hapusSemua($id)
    {
        $hapus = DB::delete("DELETE FROM renduk_detail WHERE renduk_id = ?", [$id]);        

        if ($hapus) {
            toastr()->success('Data berhasil dihapus');
        } else {
            toastr()->error('Data gagal dihapus');
        }
        // return back()->with('autofocus', true);
        return back();
    }

    public function verifikasi(Request $request)
    {
        $id                 = $request->renduk_id;
        $status_verifikasi  = $request->status_verifikasi;
        $pertanyaan         = 'Apakah data sudah terisi lengkap dan sesuai dengan satuannya?';
        $jawaban            = $request->jawaban;

        if ($status_verifikasi == "Sudah Verifikasi") {
            $data_status_verifikasi = "BPS";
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
            $verifikasi->verifikator       = "walidata";
            $verifikasi->status_verifikasi = $status_verifikasi;
            $verifikasi->keterangan        = $keterangan;
            $verifikasi->save();

            // NOTIFIKASI
            $notifikasi = new NotifikasiController;

            // PENERIMA NOTIF
                
            $walidata_pendukung = WalidataPendukung::where('skpd_id', $data->skpd_id)->first();

            if ($data_status_verifikasi == "produsen data") {
                $user_penerima    = $data->skpd->user_id;
                $keterangan_notif = $status_verifikasi.' : '.$keterangan;

                // ke SKPD jika Perlu Perbaikan
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata', $user_penerima, $keterangan_notif]);

                // ke Walidata Pendukung jika Perlu Perbaikan
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata', $walidata_pendukung->user_id, $keterangan_notif]);
            } else {
                $user_penerima    = User::where('role_id', 4)->first();
                $keterangan_notif = $status_verifikasi;

                // ke BPS
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata', $user_penerima->id, $keterangan_notif]);

                // ke Walidata Pendukung
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata', $walidata_pendukung->user_id, $keterangan_notif]);
                
                // ke SKPD
                $notifikasi->notif([$data->uuid, 'Renduk', 'Walidata', $data->skpd->user_id, $keterangan_notif]);
            }

            // FORM VERIFIKASI
            $form_verifikasi = new FormVerifikasiController;
            $form_verifikasi->simpanRenduk([$data->id, 'Walidata', $pertanyaan, $jawaban]);

        }

        toastr()->success('Verifikasi Data Berhasil');
        return redirect()->back();
    }

    public function batal_verifikasi(Request $request)
    {
        $id           = $request->id;
        $uuid_renduk  = $request->uuid_renduk;

        $data = Renduk::whereId($id)->first();
        $data->status_verifikasi = 'walidata';
        
        if ($data->update()) {
            $verifikasi = VerifikasiRenduk::where('renduk_id', $id)->where('verifikator', 'walidata')->latest()->first();
            if ($verifikasi) {
                $verifikasi->delete();
            }
            
            $form_verifikasi = FormVerifikasiRenduk::where('renduk_id', $id)->where('verifikator', 'Walidata')->latest()->first();
            if ($form_verifikasi) {
                $form_verifikasi->delete();
            }

            $notif = Notifikasi::where('uuid_jenis_data', $uuid_renduk)->where('dari', 'Walidata')->get();
            if ($notif->count() > 0) {
                foreach ($notif as $item) {
                    $item->delete();
                }
            }

            toastr()->success('Verifikasi Data Berhasil Dibatalkan');
            return redirect()->back();
        }
    }

    public function reset_verifikasi(Request $request)
    {
        $id              = $request->id;
        $uuid_jenis_data = $request->uuid;

        $data = Renduk::whereId($id)->first();
        $data->status_verifikasi = 'produsen data';
        
        if ($data->update()) {
            $verifikasi = VerifikasiRenduk::where('renduk_id', $id)->get();
            if ($verifikasi->count() > 0) {
                foreach ($verifikasi as $item) {
                    $item->delete();
                }
            }
            
            $form_verifikasi = FormVerifikasiRenduk::where('renduk_id', $id)->get();
            if ($form_verifikasi->count() > 0) {
                foreach ($form_verifikasi as $item) {
                    $item->delete();
                }
            }

            $notif = Notifikasi::where('uuid_jenis_data', $uuid_jenis_data)->get();
            if ($notif->count() > 0) {
                foreach ($notif as $item) {
                    $item->delete();
                }
            }

            toastr()->success('Reset Verifikasi Berhasil');
            return redirect()->route('admin.walidataIndex');
        }
    }

    public function publish(Request $request)
    {
        $id = $request->id;

        $data = Renduk::where('id', $id)->first();
        $data->status_publish = 1;

        if ($data->update()) {
            // NOTIFIKASI
            $notifikasi = new NotifikasiController;

            $user_bps         = User::where('role_id', 4)->first();
            $user_penerima1   = $user_bps->id;
            
            $user_penerima2   = $data->skpd->walidata_pendukung->user_id;
            $keterangan_notif = "Data telah di Publish";

            // ke BPS
            $notifikasi->notif([$data->uuid, "Renduk", 'Walidata', $user_penerima1, $keterangan_notif]);

            // ke Walidata Pendukung
            $notifikasi->notif([$data->uuid, "Renduk", 'Walidata', $user_penerima2, $keterangan_notif]);
            
            // ke SKPD
            $notifikasi->notif([$data->uuid, "Renduk", 'Walidata', $data->skpd->user_id, $keterangan_notif]);
        }

        toastr()->success('Data berhasil di publish');
        return redirect()->back();
    }

    public function batal_publish(Request $request)
    {
        $id = $request->id;

        $data = Renduk::where('id', $id)->first();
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
