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
            $jenis_data   = JenisData::orderBy('jenis_data', 'ASC')->get();
            $data         = $jenis_data->map(function ($item) {
                $arr1     = ["data", "banjarmasin", "satu data"];
                $stat     = $item->jenis_data;
                $arr2     = explode(' ', $stat);

                if (count($arr2) > 3) {
                    $slice    = array_slice($arr2, 0, -2); 
                    $keyword  = array_merge($arr1, $slice);
                } else {
                    $keyword  = array_merge($arr1, $arr2);
                }

                $row = [
                            "@type"         => "dcat:Dataset",
                            "accessLevel"   => "public",
                            "contactPoint"  =>  [
                                                    "fn"       => "Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin",
                                                    "hasEmail" => "mailto:diskominfotik@mail.banjarmasinkota.go.id"
                                                ],
                            "description"   => "Data tentang ". (string)$item->jenis_data. " Tahun ".$item->tahun,
                            "distribution"  =>  [
                                                    [
                                                        "@type"       => "dcat:Distribution",
                                                        "accessURL"   => route('landing.data.statistik', $item->uuid),
                                                        "downloadURL" => route('landing.apiUnduhExcelIndex', $item->uuid),
                                                        "mediaType"   => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                                                        "format"      => "xlsx",
                                                        "description" => "Resource berisi ". (string)$item->jenis_data. " Tahun ".$item->tahun,
                                                        "title"       => (string)$item->jenis_data. " Tahun ".$item->tahun
                                                    ]
                                                ],
                            "identifier"    => (string)$item->uuid,
                            "issued"        => Carbon::parse($item->created_at)->format('Y-m-d'),
                            "keyword"       => $keyword,
                            "landingPage"   => route('landing.data.statistik', $item->uuid),
                            "accrualPeriodicity" => (string)$item->frekuensi_penyelenggaraan,
                            "modified"      => Carbon::parse($item->updated_at)->format('Y-m-d'),
                            "publisher"     =>  [
                                                    "@type" => "org:Organization",
                                                    "name"  => (string)$item->skpd->nama_skpd
                                                ],
                            "theme"         => [(string)$item->bidang_urusan ? $item->bidang_urusan->bidang_urusan : ""],
                            "title"         => (string)$item->jenis_data. " Tahun ".$item->tahun
                        ];

                return $row;
            });

            $result = [
                "@context"    => "https://project-open-data.cio.gov/v1.1/schema/catalog.jsonld",
                "@id"         => "https://data.kalselprov.go.id/json",
                "@type"       => "dcat:Catalog",
                "conformsTo"  => "https://project-open-data.cio.gov/v1.1/schema",
                "describedBy" => "https://project-open-data.cio.gov/v1.1/schema/catalog.json",
                "dataset"     => $data
            ];
            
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
