<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\JenisData;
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
                $row = [
                        'id'            => (string)$item->uuid,
                        'dataset'       => (string)$item->jenis_data,
                        'deskripsi'     => (string)$item->jenis_data,
                        'tanggal_input' => (string)date('Y-m-d', strtotime($item->created_at)),
                        'pembuat_data'  => (string)$item->skpd->nama_skpd,
                        'tema'          => (string)$item->bidang_urusan ? $item->bidang_urusan->bidang_urusan : "",
                        'halaman_asal'  => route('landing.data.statistik', $item->uuid),
                        'download'      => route('landing.apiUnduhExcelIndex', $item->uuid),
                       ];
                return $row;
            });

            $final = ["dataset" => $data];
            
            return response()->json($final, Response::HTTP_OK);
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
