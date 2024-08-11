<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\JenisData;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Sanctum\PersonalAccessToken;

class StatistikController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
    }

    public function satuDataBanua()
    {    
        try {
            $jenis_data = JenisData::orderBy('jenis_data', 'ASC')->get();
            $data = $jenis_data->map(function ($item) {
                // $row = [
                //         'id'            => (string)$item->uuid,
                //         'dataset'       => (string)$item->jenis_data,
                //         'deskripsi'     => (string)$item->jenis_data,
                //         'tanggal_input' => (string)date('Y-m-d', strtotime($item->created_at)),
                //         'pembuat_data'  => (string)$item->skpd->nama_skpd,
                //         'tema'          => (string)$item->bidang_urusan ? $item->bidang_urusan->bidang_urusan : "",
                //         'halaman_asal'  => route('landing.data.statistik', $item->uuid),
                //         'download'      => route('landing.apiUnduhExcelIndex', $item->uuid),
                //        ];
                $row2 = [
                            "@type"         => "dcat:Dataset",
                            "accessLevel"   => "public",
                            "contactPoint"  =>  [
                                                    "fn"       => (string)$item->skpd->nama_skpd,
                                                    "hasEmail" => "diskominfotik@mail.banjarmasinkota.go.id"
                                                ],
                            "description"   => "Data tentang ". (string)$item->jenis_data,
                            "distribution"  =>  [
                                                    [
                                                        "@type"       => "dcat:Distribution",
                                                        "downloadURL" => route('landing.apiUnduhExcelIndex', $item->uuid),
                                                        "mediaType"   => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                                                        "format"      => "xlsx",
                                                        "description" => "Resource berisi ". (string)$item->jenis_data,
                                                        "title"       => (string)$item->jenis_data
                                                    ]
                                                ],
                            "identifier"    => (string)$item->uuid,
                            "issued"        => Carbon::parse($item->created_at)->format('Y-m-d'),
                            "keyword"       =>  [
                                                    "data",
                                                    "banjarmasin",
                                                    "satu data",
                                                    "statistik"
                                                ],
                            "landingPage"   => "https://data.kalselprov.go.id/dataset/data/110",
                            "modified"      => Carbon::parse($item->updated_at)->format('Y-m-d'),
                            "publisher"     =>  [
                                                    "@type" => "org:Organization",
                                                    "name"  => (string)$item->skpd->nama_skpd
                                                ],
                            "theme"         => [(string)$item->bidang_urusan ? $item->bidang_urusan->bidang_urusan : ""],
                            "title"         => (string)$item->jenis_data
                        ];

                return $row2;
            });

            $result = ["dataset" => $data];
            
            return response()->json($result, Response::HTTP_OK);
        } catch (QueryException $e) {
            $error = [
                'error' => $e->getMessage()
            ];
            return response()->json($error, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
