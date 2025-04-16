<?php

namespace App\Http\Controllers;

use App\Models\AttributeDetail;
use App\Models\DataAttribute;
use App\Models\DataStatistik;
use App\Models\DefinisiOperasional;
use App\Models\Grafik;
use App\Models\JenisData;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\{NotifikasiController, FormVerifikasiController};
use App\Models\FormPertanyaan;
use App\Models\FormVerifikasi;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DataStatistikBpsController extends Controller
{
    public function index($jenis_data_id)
    {
        // UPDATE STATUS BACA NOTIF
        $notifikasi = new NotifikasiController;
        $notifikasi->update_status_baca($jenis_data_id, Auth::user()->id);
        
        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();
        $definisi_operasional = DefinisiOperasional::where('jenis_data_id', $jenis_data->id)->get();
        $globalRowSpan  = 0;

        $jenis_data->data_attribute->map(function ($item) use ($globalRowSpan, $jenis_data) {
            $countAttributeDetail = $item->attribute_detail->count();
            if ($countAttributeDetail > 0) {
                $item['set_colspan'] = $countAttributeDetail;
                $globalRowSpan = 2;
                $jenis_data['globalRowSpan'] = $globalRowSpan;
            }
            return $jenis_data;
            return $item;
        });


        // FORM PERTANYAAN
        $pertanyaan = FormPertanyaan::orderBy('nomor', 'ASC')->get();
        $formPertanyaan = $pertanyaan->map(function ($item) {
            // CARI LINK DI PERTANYAAN
            $pattern = '/(https?:\/\/[^\s]+)/i';

            if (preg_match($pattern, $item->pertanyaan, $matches)) {
                $url = $matches[0];

                $stringWithoutLinks = preg_replace($pattern, '', $item->pertanyaan); //HAPUS DULU TEKS LINK DI DATABASE
                $link = "<a href='".$url."'>".$url."</a>"; // BUAT LINK BARU
                $item->url = $url;
                $item->tanya = $stringWithoutLinks;
            } else {
                $item->url = "";
                $item->tanya = $item->pertanyaan;
            }

            return $item;
        });

        // FORM VERIFIKASI
        $formVerifikasi = FormVerifikasi::where('jenis_data_id', $jenis_data->id)->get();

        // dd($jenis_data->data_attribute);

        // SHOW DATA
        $result = DB::table('data_statistik')->select('kode_input', DB::raw("GROUP_CONCAT(input ORDER BY id SEPARATOR '--') as input"))->where('jenis_data_id', $jenis_data->id)
            ->groupBy('kode_input')
            ->get()
            ->map(function ($row) {
                $result = explode(',', $row->input);
                foreach ($result as $item) {
                    [$key, $value] = $item;
                    $row->{$key} = $value;
                }
                return collect($row);
            });



        // SUM DATA
        if ($jenis_data->globalRowSpan > 0) {
            $getsum = DataStatistik::select('attribute_detail_id')
                ->where('jenis_data_id', $jenis_data->id)
                ->groupBy('attribute_detail_id')
                ->get()
                ->map(function ($item) {
                    $rows = DB::select("
                        SELECT kode_input, SUM(CASE WHEN a.tipe_data = 'number' THEN d.input ELSE 0 END) as jumlah
                        FROM data_statistik d
                        INNER JOIN attribute_detail a ON d.attribute_detail_id = a.id
                        WHERE d.attribute_detail_id = ?
                        GROUP BY kode_input, d.attribute_detail_id
                    ", [$item->attribute_detail_id]);
        
                    $jumlahTotal = array_sum(array_column($rows, 'jumlah'));
                    return $jumlahTotal > 0 ? $jumlahTotal : null;
                });

            // Akumulasi total termasuk kolom "Jumlah"
            $totalJumlah = $getsum->filter()->sum();
            
            $sum = $getsum->map(function ($item) {
                return $item !== null ? format_rupiah($item) : '-';
            });
            
            // Tambahkan kolom "Jumlah" di akhir
            $sum->push(format_rupiah($totalJumlah));

        } else {
            $getsum = DataStatistik::select('attribute_id')
                ->where('jenis_data_id', $jenis_data->id)
                ->groupBy('attribute_id')
                ->get()
                ->map(function ($item) {
                    $rows = DB::select("
                        SELECT kode_input, SUM(CASE WHEN a.tipe_data = 'number' THEN d.input ELSE 0 END) as jumlah
                        FROM data_statistik d
                        INNER JOIN attribute a ON d.attribute_id = a.id
                        WHERE d.attribute_id = ?
                        GROUP BY kode_input, d.attribute_id
                    ", [$item->attribute_id]);
        
                    $jumlahTotal = array_sum(array_column($rows, 'jumlah'));
                    return $jumlahTotal > 0 ? $jumlahTotal : null;
                });

            // Akumulasi total termasuk kolom "Jumlah"
            $totalJumlah = $getsum->filter()->sum();
            
            $sum = $getsum->map(function ($item) {
                return $item !== null ? format_rupiah($item) : '-';
            });
        }

        

        // GRAFIK BAR CHART DINAMIS

        // label di grafik
        $datagrafik     = Grafik::where('jenis_data_id', $jenis_data->id)->first();

        if ($datagrafik) {
            $getgrafiklabel = DataStatistik::where('attribute_id', $datagrafik->nama_label)->get();
            $arrgrafiklabel = $getgrafiklabel->map(function ($item) {
                return $item->input;
            })->toArray();

            // dataset di grafik
            if ($jenis_data->globalRowSpan > 0) { // cek yg punya attribute detail
                $getdataset = AttributeDetail::where('attribute_id', $datagrafik->dataset)->get();
                $arrdataset = $getdataset->map(function ($item2) {

                    // color     random
                    $color_rand   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);

                    $getstatistik = DataStatistik::where('attribute_detail_id', $item2->id)->get();
                    $stat = $getstatistik->map(function ($row) {
                        return $row->input;
                    })->toArray();
                    return [
                        "label" => $item2->detail_attribute,
                        "backgroundColor" => $color_rand,
                        "borderColor" => $color_rand,
                        "data" => $stat,
                    ];
                })->toArray();

                $label  = ["label" => $arrgrafiklabel];
                $grafik = $arrdataset;
            } else {
                $getdataset = DataAttribute::where('id', $datagrafik->dataset)->first();
                // $arrdataset = $getdataset->map(function ($item2) {

                // color     random
                $color_rand   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);

                $getstatistik = DataStatistik::where('attribute_id', $getdataset->id)->get();
                $stat = $getstatistik->map(function ($row) {
                    return $row->input;
                })->toArray();
                $arrdataset[] = [
                    "label" => $getdataset->nama_attribute,
                    "backgroundColor" => $color_rand,
                    "borderColor" => $color_rand,
                    "data" => $stat,
                ];
                // })->toArray();
                $label  = ["label" => $arrgrafiklabel];
                $grafik = $arrdataset;
            }
        } else {
            $label  = [];
            $grafik = [];
        }

        // dd($label, $grafik);


        $morrislabel = [];
        $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
        $datamorris = [];

        // GRAFIK EXTRA BAR CHART MORRIS
        if ($datagrafik) {
            if ($jenis_data->globalRowSpan > 0) { // cek yg punya attribute detail
                $getmorris = $getdataset->map(function ($item) {
                    $getstatistik = DataStatistik::where('attribute_detail_id', $item->id)->get();
                    $stat = $getstatistik->map(function ($row) {
                        return $row->input;
                    })->toArray();

                    $data = [$item->detail_attribute => array_sum($stat)];
                    return $data;
                })->toArray();

                $datamorris = [];
                foreach ($getmorris as $row) {
                    $datamorris[] = $row;
                }
                $datamorris[] = ["y" => 2022];
                $datamorris = array_merge([], ...$datamorris);

                foreach ($getmorris as $labelmorris) {
                    foreach ($labelmorris as $keymorris => $rowmorris) {
                        $morrislabel[] = $keymorris;
                        $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
                    }
                }
            } else {
                // $getmorris = $getdataset->map(function ($item) {
                $getstatistik = DataStatistik::where('attribute_id', $getdataset->id)->get();
                $stat = $getstatistik->map(function ($row) {
                    return $row->input;
                })->toArray();

                $datamorris = [$getdataset->nama_attribute => array_sum($stat), "y" => $jenis_data->tahun];
                // return $data;
                // })->toArray();

                // $datamorris = [];
                // foreach ($getmorris as $row) {
                //     $datamorris[] = $row;
                // }
                // $datamorris[] = ["y" => 2022];
                // $datamorris = array_merge([], ...$datamorris);

                $getmorris = DataStatistik::where('attribute_id', $getdataset->id)->first();

                $morrislabel[] = $getmorris->attribute->nama_attribute;
                $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            }
        } else {
            $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            $datamorris = [];
            $morrislabel = [];
        }

        // dd($morrislabel);


        return view('bps.data-statistik.index', compact('definisi_operasional', 'jenis_data', 'datagrafik', 'result', 'sum', 'grafik', 'label', 'datamorris', 'morrislabel', 'color_random', 'formVerifikasi', 'formPertanyaan'));
    }

    public function verifikasi(Request $request)
    {
        $id                = $request->id;
        $status_verifikasi = $request->status_verifikasi;
        $jawaban_1          = $request->jawaban_1;
        $jawaban_2          = $request->jawaban_2;
        $jawaban_3          = $request->jawaban_3;

        if ($status_verifikasi == "Sudah Verifikasi") {
            $data_status_verifikasi = "walidata";
            $keterangan             = "";

        } else
        if ($status_verifikasi == "Perlu Perbaikan") {
            $data_status_verifikasi = "produsen data";
            $keterangan             = $request->keterangan;
        }
        
        $data                    = JenisData::whereId($id)->first();
        $data->status_verifikasi = $data_status_verifikasi;

        if ($data->update()) {
            // SIMPAN KE RIWAYAT VERIFIKASI
            $verifikasi                    = new Verifikasi;
            $verifikasi->jenis_data_id     = $id;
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
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'BPS ', $user_penerima, $keterangan_notif]);

                // ke Walidata
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'BPS', $user_penerima1, $keterangan_notif]);

                // ke Walidata Pendukung
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'BPS', $user_penerima2, $keterangan_notif]);
                
            } else {
                $keterangan_notif = $status_verifikasi;

                // ke Walidata
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'BPS', $user_penerima1, $keterangan_notif]);

                // ke Walidata Pendukung
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'BPS', $user_penerima2, $keterangan_notif]);
                
                // ke SKPD
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'BPS', $data->skpd->user_id, $keterangan_notif]);
            }

            // FORM VERIFIKASI
            $form_verifikasi = new FormVerifikasiController;
            $form_verifikasi->simpan([$data->id, 'BPS',
                $jawaban_1, $jawaban_2, $jawaban_3
            ]);
        }

        toastr()->success('Verifikasi Data Berhasil');
        return redirect()->route('bps.data_statistik', $data->uuid);
    }

    public function batal_verifikasi(Request $request)
    {
        $id              = $request->id;
        $uuid_jenis_data = $request->uuid_jenis_data;

        $data = JenisData::whereId($id)->first();
        $data->status_verifikasi = 'bps';
        
        if ($data->update()) {
            $verifikasi = Verifikasi::where('jenis_data_id', $id)->where('verifikator', 'bps')->latest()->first();
            if ($verifikasi) {
                $verifikasi->delete();
            }
            
            $form_verifikasi = FormVerifikasi::where('jenis_data_id', $id)->where('verifikator', 'BPS')->latest()->first();
            if ($form_verifikasi) {
                $form_verifikasi->delete();
            }

            $notif = Notifikasi::where('uuid_jenis_data', $uuid_jenis_data)->where('dari', 'BPS')->get();
            if ($notif->count() > 0) {
                foreach ($notif as $item) {
                    $item->delete();
                }
            }

            toastr()->success('Verifikasi Data Berhasil Dibatalkan');
            return redirect()->route('bps.data_statistik', $uuid_jenis_data);
        }
    }
}
