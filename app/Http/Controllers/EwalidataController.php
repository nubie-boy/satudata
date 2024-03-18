<?php

namespace App\Http\Controllers;

use App\Models\SipdBidangUrusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EwalidataController extends Controller
{
    public function index()
    {
        $bidangurusan = SipdBidangUrusan::orderBy('kodebidang', 'ASC')->get();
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
        // $response = Http::accept('application/json')->withToken('414ec98afb50e1df57583326e1cecb8a')
        //             ->get("https://sipd.go.id/ewalidata/serv/get_dssd_final?kodepemda=6371&tahun=2022")
        //             ->collect();

        // foreach ($response as $item) {
        //     $data[] = [
        //         "kodeindikator"    => $item['kodeindikator'],
        //         "uraian_indikator" => $item['uraian_indikator'],
        //         "tahun"            => $item['data'],
        //     ];
        // }

        // $tes1 = [
        //     "kode" => '001',
        //     "uraian" => 'data satu',
        //     "tahun1" => 100
        // ];

        // $tes2 = [
        //     "kode" => '001',
        //     "uraian" => 'data satu',
        //     "tahun2" => 120
        // ];

        // dd(array_intersect($tes1, $tes2));

        return view('admin.e-walidata.index', compact('bidangurusan'));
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

        toastr()->success("Data bidang urusan berhasil disimpan");
        return redirect()->back();
    }
}
