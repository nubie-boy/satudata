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


    // PAKAI PAGINATION
    // public function satuDataPusat(Request $request)
    // {
    //     try {
    //         // Ambil parameter pagination
    //         $perPage = $request->get('per_page', 10); // default 10
    //         $page    = $request->get('page', 1);

    //         // Query paginated
    //         $jenis_data = JenisData::where('status_publish', 1)
    //             ->paginate($perPage, ['*'], 'page', $page);

    //         // Map data ke DCAT Dataset
    //         $mappedData = $jenis_data->getCollection()->map(function ($item) {
    //             $skpd = $item->skpd->nama_skpd;

    //             $arr1 = ["data", "banjarmasin", "satu data"];
    //             $arr2 = explode(' ', $item->jenis_data);

    //             if (count($arr2) > 3) {
    //                 $slice = array_slice($arr2, 0, -2);
    //                 $keyword = array_merge($arr1, $slice);
    //             } else {
    //                 $keyword = array_merge($arr1, $arr2);
    //             }

    //             return [
    //                 "@type" => "dcat:Dataset",
    //                 "accessLevel" => "public",
    //                 "contactPoint" => [
    //                     "fn" => "Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin",
    //                     "hasEmail" => "diskominfotik@banjarmasinkota.go.id"
    //                 ],
    //                 "distribution" => [
    //                     [
    //                         "@type" => "dcat:Distribution",
    //                         "downloadURL" => route('landing.apiUnduhCsv', $item->uuid),
    //                         "mediaType" => "text/csv",
    //                         "format" => "csv",
    //                         "title" => (string)$item->jenis_data
    //                     ],
    //                     [
    //                         "@type" => "dcat:Distribution",
    //                         "downloadURL" => route('landing.apiUnduhExcelIndex', $item->uuid),
    //                         "mediaType" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    //                         "format" => "xlsx",
    //                         "title" => (string)$item->jenis_data
    //                     ]
    //                 ],
    //                 "identifier" => "ee3d5236-fccc-5ca1-bc10-ed5cb324dde0",
    //                 "issued" => Carbon::parse($item->created_at)->format('Y-m-d H:i:s'),
    //                 "landingPage" => route('landing.data.statistik', $item->uuid),
    //                 "modified" => Carbon::parse($item->updated_at)->format('Y-m-d H:i:s'),
    //                 "accrualPeriodicity" => (string)$item->frekuensi_pemutakhiran_data,
    //                 "publisher" => [
    //                     "@type" => "org:Organization",
    //                     "name" => (string)$skpd
    //                 ],
    //                 "title" => (string)$item->jenis_data,
    //                 "description" => "Dataset ini berisi data " . (string)$item->jenis_data . " Tahun " . $item->tahun,
    //                 "keyword" => $keyword,
    //             ];
    //         });

    //         $baseUrl = "https://api-splp.layanan.go.id/portalsatudata-banjarmasinkota/1.0.1/api/data.json";
    //         $pagination = [
    //             "total"        => $jenis_data->total(),
    //             "per_page"     => $jenis_data->perPage(),
    //             "current_page" => $jenis_data->currentPage(),
    //             "last_page"    => $jenis_data->lastPage(),

    //             "next_page_url" => $jenis_data->hasMorePages()
    //                 ? $baseUrl . "?page=" . ($jenis_data->currentPage() + 1)
    //                 : null,

    //             "prev_page_url" => ($jenis_data->currentPage() > 1)
    //                 ? $baseUrl . "?page=" . ($jenis_data->currentPage() - 1)
    //                 : null,
    //         ];


    //         // Response DCAT + Pagination
    //         $result = [
    //             "@context"    => "https://project-open-data.cio.gov/v1.1/schema/catalog.jsonld",
    //             "@id"         => "",
    //             "@type"       => "dcat:Catalog",
    //             "conformsTo"  => "https://project-open-data.cio.gov/v1.1/schema",
    //             "describedBy" => "https://project-open-data.cio.gov/v1.1/schema/catalog.json",

    //             // PAGINATED DATASET
    //             "dataset"     => $mappedData,

    //             // PAGINATION META
    //             "pagination" => $pagination
    //         ];

    //         return response()->json($result, Response::HTTP_OK);

    //     } catch (QueryException $e) {

    //         return response()->json([
    //             'error' => $e->getMessage()
    //         ], Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }


    public function satuDataPusat()
    {    
        try {
            $jenis_data   = JenisData::where('status_publish', 1)->get();
            $data         = $jenis_data->map(function ($item) {
                $skpd = $item->skpd->nama_skpd;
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
                        "@type" => "dcat:Dataset",
                        "accessLevel" => "public",
                        "contactPoint" => [
                            "fn" => "Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin",
                            "hasEmail" => "diskominfotik@banjarmasinkota.go.id"
                        ],
                        "distribution" => [
                            [
                                "@type" => "dcat:Distribution",
                                "downloadURL" => route('landing.apiUnduhCsv', $item->uuid),
                                "mediaType" => "text/csv",
                                "format" => "csv",
                                "title" => (string)$item->jenis_data
                            ],
                            [
                                "@type" => "dcat:Distribution",
                                "downloadURL" => route('landing.apiUnduhExcelIndex', $item->uuid),
                                "mediaType" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                                "format" => "xlsx",
                                "title" => (string)$item->jenis_data
                            ]
                        ],
                        "identifier" => "ee3d5236-fccc-5ca1-bc10-ed5cb324dde0",
                        "issued" => Carbon::parse($item->created_at)->format('Y-m-d H:i:s'),
                        "landingPage" => route('landing.data.statistik', $item->uuid),
                        "modified" => Carbon::parse($item->updated_at)->format('Y-m-d H:i:s'),
                        "accrualPeriodicity" => (string)$item->frekuensi_pemutakhiran_data,
                        "publisher" => [
                            "@type" => "org:Organization",
                            "name" => (string)$skpd
                        ],
                        "title" => (string)$item->jenis_data,
                        "description" => "Dataset ini berisi data ". (string)$item->jenis_data. " Tahun ".$item->tahun,
                        // "keyword" => $keyword,
                        "keyword" => [str_replace(',', '', (string)$item->bidang_urusan->bidang_urusan)]
                ];

                return $row;
            });

            $result = [
                "@context"    => "https://project-open-data.cio.gov/v1.1/schema/catalog.jsonld",
                "@id"         => "",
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

    public function satuDataBanua()
    {    
        try {
            $jenis_data   = JenisData::where('status_publish', 1)->get();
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
                            "@type"              => "dcat:Dataset",
                            "title"              => (string)$item->jenis_data. " Tahun ".$item->tahun,
                            "description"        => "Data tentang ". (string)$item->jenis_data. " Tahun ".$item->tahun,
                            "keyword"            => $keyword,
                            "theme"              => [(string)$item->bidang_urusan ? $item->bidang_urusan->bidang_urusan : ""],
                            "issued"             => Carbon::parse($item->created_at)->format('Y-m-d'),
                            "landingPage"        => route('landing.data.statistik', $item->uuid),
                            "accrualPeriodicity" => (string)$item->frekuensi_penyelenggaraan,
                            "publisher"          => [
                                                        "@type" => "org:Organization",
                                                        "name"  => (string)$item->skpd->nama_skpd
                                                    ],
                            "contactPoint"       => [
                                                        "fn"       => "Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin",
                                                        "hasEmail" => "mailto:diskominfotik@mail.banjarmasinkota.go.id"
                                                    ],
                            "identifier"         => (string)$item->uuid,
                            "accessLevel"        => "public",
                            "modified"           => Carbon::parse($item->updated_at)->format('Y-m-d'),
                            "distribution"       =>  [
                                                        [
                                                            "@type"       => "dcat:Distribution",
                                                            "title"       => (string)$item->jenis_data. " Tahun ".$item->tahun,
                                                            "accessURL"   => route('landing.data.statistik', $item->uuid),
                                                            "downloadURL" => route('landing.apiUnduhExcelIndex', $item->uuid),
                                                            "description" => "Resource berisi ". (string)$item->jenis_data. " Tahun ".$item->tahun,
                                                            "mediaType"   => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                                                            "format"      => "xlsx",
                                                        ]
                                                    ],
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
