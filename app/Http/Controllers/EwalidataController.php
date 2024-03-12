<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EwalidataController extends Controller
{
    public function index()
    {
        // $response = $client->request('POST', '/api/user', [
        //     'headers' => [
        //         'Authorization' => 'Bearer '.$token,
        //         'Accept' => 'application/json',
        //     ],
        // ]);

        // DATA RESPONSE
        // {
        //     "kodeindikator": "1.01.000497",
        //     "uraian_indikator": "Jumlah Sekolah Dasar negeri",
        //     "satuan": "Unit",
        //     "kodebidang": "1.01",
        //     "uraibidang": "URUSAN PEMERINTAHAN BIDANG PENDIDIKAN",
        //     "kodepemda": "6371",
        //     "kodekec": "0",
        //     "tahun": "2020",
        //     "data": "208",
        //     "catatan_verifikasi_walidata": null,
        //     "tanggal_verifikasi_walidata": null,
        //     "verifikator_walidata": null,
        //     "catatan_verifikasi_pembinadata": null,
        //     "tanggal_verifikasi_pembinadata": null,
        //     "verifikator_pembinadata": null,
        //     "status": "AKTIF",
        //     "lastupdate": "2023-10-23 10:17:53"
        // },

        // TAHUN 2022
        $response = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
                    ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=2022")
                    ->collect();

        foreach ($response as $item) {
            $data[] = [
                "kodeindikator"    => $item['kodeindikator'],
                "uraian_indikator" => $item['uraian_indikator'],
                "tahun"            => $item['data'],
            ];
        }

        $tes1 = [
            "kode" => '001',
            "uraian" => 'data satu',
            "tahun1" => 100
        ];

        $tes2 = [
            "kode" => '001',
            "uraian" => 'data satu',
            "tahun2" => 120
        ];

        foreach ($tes1 as $key1 => $item1) {            
            foreach ($tes2 as $key2 => $item2) {            
                // if ($item1['kode'] == $item2['kode']) {
                //     $res[] = [
                //         "kode" => $item1['kode'],
                //         "uraian" => $item1['uraian'],
                //         "2020" => $item1['tahun1'],
                //         "2021" => $item1['tahun2'],
                //     ];
                // }
                $res[] = [$key1, $item2];
            }
        }

        // dd(array_intersect($tes1, $tes2));
        dd($res);

        return view('admin.e-walidata.index', compact('data'));
    }
}
