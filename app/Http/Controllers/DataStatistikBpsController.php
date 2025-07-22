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
        $definisi_operasional = DefinisiOperasional::with('attribute')->where('jenis_data_id', $jenis_data->id)->get();
        // $definisi_operasional = DefinisiOperasional::where('definisi_operasional.jenis_data_id', $jenis_data->id)
        //     ->leftjoin('attribute', 'definisi_operasional.attribute_id', '=', 'attribute.id')
        //     ->orderByRaw('CASE WHEN attribute.urutan IS NULL OR attribute.urutan = 0 THEN 1 ELSE 0 END')
        //     ->orderBy('attribute.urutan', 'asc')
        //     ->orderBy('attribute.id', 'asc')
        //     ->select('definisi_operasional.*', 'attribute.urutan')
        //     ->get();

        $globalRowSpan = 0;
        $totalThCount = 0;

        $jenis_data->data_attribute->map(function ($item) use (&$globalRowSpan, &$totalThCount, $jenis_data) {
            $countAttributeDetail = $item->attribute_detail->count();
            if ($countAttributeDetail > 0) {
                $item['set_colspan'] = $countAttributeDetail;
                $globalRowSpan = 2;
            } else {
                $item['set_colspan'] = 0;
            }
            return $item;
        });

        // Hitung jumlah kolom th pada baris pertama
        $baseTh = 3; // kolom default: '#', 'No', 'Aksi'
        $colspanCount = $jenis_data->data_attribute->reduce(function ($carry, $item) {
            return $carry + ($item->set_colspan > 0 ? $item->set_colspan : 1);
        }, 0);

        $totalThCount = $baseTh + $colspanCount;
        $jenis_data['globalRowSpan'] = $globalRowSpan;
        $jenis_data['totalThCount'] = $totalThCount;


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
        $tes_tampil = DB::table('data_statistik')
            ->leftJoin('attribute', 'data_statistik.attribute_id', '=', 'attribute.id')
            ->leftJoin('attribute_detail', 'data_statistik.attribute_detail_id', '=', 'attribute_detail.id')
            ->select(
                'data_statistik.urutan',
                'data_statistik.kode_input',
                'data_statistik.input',
                'data_statistik.attribute_id',
                'data_statistik.attribute_detail_id',
                DB::raw('COALESCE(attribute_detail.tipe_data, attribute.tipe_data) as tipe_data')
            )
            ->where('data_statistik.jenis_data_id', $jenis_data->id)
            ->orderByRaw('COALESCE(data_statistik.urutan, data_statistik.id)')
            ->orderBy('data_statistik.kode_input')
            ->orderBy('data_statistik.id')
            ->get();

        $result = $tes_tampil->groupBy('kode_input')->map(function ($items, $kodeInput) {
            $inputString = $items->pluck('input')->implode('--');
        
            $rawInputs = $items->map(function ($item) {
                return [
                    'value' => $item->input,
                    'attribute_id' => $item->attribute_id,
                    'attribute_detail_id' => $item->attribute_detail_id,
                    'tipe_data' => $item->tipe_data,
                ];
            })->toArray();
        
            return [
                'kode_input' => $kodeInput,
                'input' => $inputString,
                'raw_inputs' => $rawInputs
            ];
        });
        // ->values();

        // SUM DATA
        $sum = [];
        $tipeDataKolom = [];

        foreach ($tes_tampil->groupBy('kode_input') as $rows) {
            foreach ($rows->values() as $index => $row) {
                // Catat tipe_data per kolom
                $tipeDataKolom[$index] = $row->tipe_data;

                if (!isset($sum[$index])) {
                    $sum[$index] = 0;
                }

                if ($row->tipe_data === 'number' && is_numeric($row->input)) {
                    $sum[$index] += (float) $row->input;
                }
            }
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


        return view('bps.data-statistik.index', compact('definisi_operasional', 'jenis_data', 'datagrafik', 'result', 'sum', 'tipeDataKolom', 'grafik', 'label', 'datamorris', 'morrislabel', 'color_random', 'formVerifikasi', 'formPertanyaan', 'totalThCount'));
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
            return redirect()->back();
        }
    }
}
