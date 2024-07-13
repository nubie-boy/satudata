<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\JenisData;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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
                        // 'id'                         => $item->id,
                        // 'uuid'                       => $item->uuid,
                        // 'jenis_data'                 => $item->jenis_data,
                        // 'nama_skpd'                  => $item->skpd->nama_skpd,
                        // 'tahun'                      => $item->tahun,
                        // 'no_rekomendasi_statistik'   => $item->no_rekomendasi_statistik,
                        // 'alamat_penyelenggara'       => $item->alamat_penyelenggara,
                        // 'penanggung_jawab'           => $item->penanggung_jawab,
                        // 'jabatan_penanggung_jawab'   => $item->jabatan_penanggung_jawab,
                        // 'tujuan_kegiatan'            => $item->tujuan_kegiatan,
                        // 'frekuensi_penyelenggaraan'  => $item->frekuensi_penyelenggaraan,
                        // 'frekuensi_pengumpulan_data' => $item->frekuensi_pengumpulan_data,
                        // 'variabel_utama'             => $item->variabel_utama,
                        // 'cakupan_wilayah'            => $item->cakupan_wilayah,
                        // 'cara_pengumpulan_data'      => $item->cara_pengumpulan_data,
                        // 'petugas_pengumpulan_data'   =>$item->petugas_pengumpulan_data,

                        'id'            => $item->uuid,
                        'dataset'       => $item->jenis_data,
                        'deskripsi'     => $item->jenis_data,
                        'tanggal_input' => date('d-m-Y', strtotime($item->created_at)),
                        'pembuat_data'  => $item->skpd->nama_skpd,
                        'tema'          => $item->bidang_urusan ? $item->bidang_urusan->bidang_urusan : "",
                        'halaman_asal'  => route('landing.data.statistik', $item->uuid),
                        'download'      => route('landing.apiUnduhExcelIndex', $item->uuid),
                       ];
                return $row;
            });

            return response()->json($data, Response::HTTP_OK);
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
