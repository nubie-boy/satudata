<?php

namespace App\Http\Controllers;

use App\Models\EwaliData;
use App\Models\SipdBidangUrusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EwalidataController extends Controller
{
    public function index()
    {
        $uraibidang = '';
        $bidangurusan = SipdBidangUrusan::orderBy('kodebidang', 'ASC')->get();
        $ewalidata    = EwaliData::orderBy('kodeindikator', 'ASC')->get();

        return view('admin.e-walidata.index', compact('bidangurusan', 'ewalidata', 'uraibidang'));
    }

    public function filterEwalidata(Request $request)
    {
        $kodebidang    = $request->kodebidang;
        $bidangurusan  = SipdBidangUrusan::orderBy('kodebidang', 'ASC')->get();

        if ($kodebidang == 'all') {
            $ewalidata    = EwaliData::orderBy('kodeindikator', 'ASC')->get();
            return redirect()->route('admin.EwalidataIndex');
        } else {
            $geturaibidang = SipdBidangUrusan::where('kodebidang', $kodebidang)->first();
            $uraibidang    = $geturaibidang->uraibidang;

            $ewalidata    = EwaliData::where('kodebidang', $kodebidang)->orderBy('kodeindikator', 'ASC')->get();
            return view('admin.e-walidata.index', compact('bidangurusan', 'ewalidata', 'uraibidang'));
        }
    }

    public function getEwaliData($tahun)
    {
        // $tahun = $request->tahun;

        $response = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
                    ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=". $tahun)
                    ->collect();

        foreach ($response as $item) {
            // $d[] = $item;
            EwaliData::updateOrCreate(
                [
                    'kodeindikator'     => $item['kodeindikator'],
                ],
            [ 
                'uraian_indikator' => $item['uraian_indikator'],
                'satuan'           => $item['satuan'],
                'kodebidang'       => $item['kodebidang'],
                'uraibidang'       => $item['uraibidang'],
                'data_'.$tahun     => $item['data'],
            ]);
        }


        // TAHUN 2023
        // $response_2023 = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
        //             ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=2023")
        //             ->collect();

        // foreach ($response_2023 as $item) {
        //     $savedata = new EwaliData;
        //     $savedata->kodeindikator    = $item['kodeindikator'];
        //     $savedata->uraian_indikator = $item['uraian_indikator'];
        //     $savedata->satuan           = $item['satuan'];
        //     $savedata->kodebidang       = $item['kodebidang'];
        //     $savedata->uraibidang       = $item['uraibidang'];
        //     $savedata->data_2023        = $item['data'];
        //     $savedata->save();
        // }

        //-------------------------------------------------------//
        // $tahun_2020 = 2020;
        // $tahun_2021 = 2021;
        // $tahun_2022 = 2022;

         // TARIK dan UPDATE DATA 2022
        //  $response_2022 = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
        //  ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=". $tahun_2022)
        //  ->collect();

        //  foreach ($response_2022 as $item3) {
        //     $update3 = EwaliData::where('kodeindikator', $item3['kodeindikator'])->first();
        //     if (!empty($update3->kodeindikator)) {
        //         $update3->data_2022  = $item3['data'];
        //         $update3->update();
        //     }
        // }


        // TARIK dan UPDATE DATA 2021
        // $response_2021 = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
        // ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=". $tahun_2021)
        // ->collect();

        // foreach ($response_2021 as $item2) {
        //     $update2 = EwaliData::where('kodeindikator', $item2['kodeindikator'])->first();
        //     if (!empty($update2->kodeindikator)) {
        //         $update2->data_2021  = $item2['data'];
        //         $update2->update();
        //     }
        // }


        // TARIK dan UPDATE DATA 2020
        // $response_2020 = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
        //             ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=". $tahun_2020)
        //             ->collect();

        // foreach ($response_2020 as $item1) {
        //     $update1 = EwaliData::where('kodeindikator', $item1['kodeindikator'])->first();
        //     if (!empty($update1->kodeindikator)) {
        //         $update1->data_2020  = $item1['data'];
        //         $update1->update();
        //     }
        // }

        toastr()->success('E-Walidata berhasil disimpan');
        return redirect()->back();
    }

    public function getBidangUrusan()
    {
        // TAHUN 2022
        $response = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
                    ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=2022")
                    ->collect();

        foreach ($response as $item) {
            $data[] = $item['kodebidang']."-".$item['uraibidang'];
        }

        $unique = array_unique($data);

        foreach ($unique as $row) {
            $explode = explode('-', $row);
            $data_explode[] = $explode;
        }

        foreach ($data_explode as $val) {
            $post = new SipdBidangUrusan;
            $post->kodebidang = $val[0];
            $post->uraibidang = $val[1];
            $post->save();
        }

        // SipdBidangUrusan::truncate();

        toastr()->success("Data bidang urusan berhasil disimpan");
        return redirect()->back();
    }
}
